<?php

namespace Tests\Feature;

use App\Dao\BookDao;
use App\Dao\CartDao;
use App\Dao\LoanDao;
use App\Dao\OrderDao;
use App\Dao\PesanDao;
use App\Models\Buku;
use App\Models\Keranjang;
use App\Models\User;
use App\Support\SequentialIdGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabasePersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_cart_and_order_work_without_mysql_stored_procedures(): void
    {
        $user = User::factory()->create(['name' => 'Test Reader']);
        Auth::login($user);

        $cart = Keranjang::query()->create([
            'ID_Keranjang' => app(SequentialIdGenerator::class)->next('cart', 'C-'),
            'ID_User' => $user->id,
        ]);
        $book = $this->createBook();

        $this->assertTrue(app(CartDao::class)->addCart([
            'ISBN' => $book->ISBN,
            'jumlah' => 2,
        ]));
        $this->assertSame(3, (int) $book->fresh()->Stok);

        $this->assertTrue(app(CartDao::class)->updateCart([
            'id_keranjang' => $cart->ID_Keranjang,
            'isbn' => [$book->ISBN],
        ]));
        $this->assertTrue(app(OrderDao::class)->addOrder([
            'id_keranjang' => $cart->ID_Keranjang,
            'alamat' => 'Jl. Mawar No. 15',
            'metode_kirim' => 'Regular Delivery',
            'metode_bayar' => 'Cash on Delivery',
        ]));

        $this->assertDatabaseCount('tbpemesanan', 1);
        $this->assertDatabaseCount('tbpemesanan_detail', 1);
        $this->assertDatabaseHas('tbpembayaran', ['Status' => 'pending']);
        $this->assertDatabaseCount('tbkeranjang_buku', 0);
        $this->assertSame('Test Reader', DB::table('vieworderusers')->value('Nama'));
    }

    public function test_loan_return_updates_book_and_creates_overdue_fine(): void
    {
        $user = User::factory()->create();
        $book = $this->createBook();

        $this->assertTrue(app(LoanDao::class)->addLoan([
            'id_user' => $user->id,
            'isbn' => $book->ISBN,
            'borrow_date' => now()->subDays(9)->toDateString(),
            'max_date' => now()->subDays(2)->toDateString(),
            'return_date' => null,
            'status' => 'On-going',
        ]));
        $this->assertSame('Tidak tersedia', $book->fresh()->Status_loan);

        $this->assertFalse(app(LoanDao::class)->addLoan([
            'id_user' => $user->id,
            'isbn' => $book->ISBN,
            'borrow_date' => now()->toDateString(),
            'max_date' => now()->addDays(7)->toDateString(),
            'return_date' => null,
            'status' => 'On-going',
        ]));

        $this->assertTrue(app(LoanDao::class)->editLoan('L-0001'));

        $this->assertDatabaseHas('tbpinjaman', [
            'ID_Pinjaman' => 'L-0001',
            'Status' => 'Done',
        ]);
        $this->assertDatabaseHas('tbdenda', [
            'ID_Pinjaman' => 'L-0001',
            'Jumlah' => 20000,
        ]);
        $this->assertSame('Tersedia', $book->fresh()->Status_loan);
    }

    public function test_loan_uses_authenticated_user_instead_of_submitted_user_id(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $book = $this->createBook();

        $this->actingAs($user)
            ->post('/loan/addLoan', [
                'isbn' => $book->ISBN,
                'id_user' => $otherUser->id,
            ])
            ->assertRedirect('/Borrow/borrow');

        $this->assertDatabaseHas('tbpinjaman', [
            'ID_User' => $user->id,
            'ISBN' => $book->ISBN,
        ]);
        $this->assertDatabaseMissing('tbpinjaman', [
            'ID_User' => $otherUser->id,
            'ISBN' => $book->ISBN,
        ]);
    }

    public function test_loan_rejects_an_unknown_isbn(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/Shop/shop')
            ->post('/loan/addLoan', ['isbn' => 'unknown-isbn'])
            ->assertRedirect('/Shop/shop')
            ->assertSessionHasErrors('isbn');

        $this->assertDatabaseCount('tbpinjaman', 0);
    }

    public function test_order_cannot_use_another_users_cart(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        Auth::login($otherUser);

        $cart = Keranjang::query()->create([
            'ID_Keranjang' => app(SequentialIdGenerator::class)->next('cart', 'C-'),
            'ID_User' => $owner->id,
        ]);
        $book = $this->createBook();
        DB::table('tbkeranjang_buku')->insert([
            'ID_Keranjang' => $cart->ID_Keranjang,
            'ISBN' => $book->ISBN,
            'Jumlah_buku' => 1,
            'Total_harga' => 1000,
            'Status' => 'checked',
        ]);

        $this->assertFalse(app(OrderDao::class)->addOrder([
            'id_keranjang' => $cart->ID_Keranjang,
            'alamat' => 'Jl. Mawar No. 15',
            'metode_kirim' => 'Regular Delivery',
            'metode_bayar' => 'Cash on Delivery',
        ]));
        $this->assertDatabaseCount('tbpemesanan', 0);
        $this->assertDatabaseCount('tbkeranjang_buku', 1);
    }

    public function test_anonymous_user_cannot_create_a_message(): void
    {
        Auth::logout();

        $this->assertFalse(app(PesanDao::class)->addMessage([
            'subjek' => 'Question',
            'message' => 'Test message',
        ]));
        $this->assertDatabaseCount('tbpesan', 0);
    }

    public function test_book_cover_upload_uses_configured_media_storage(): void
    {
        config(['filesystems.media_disk' => 'media_local']);
        Storage::fake('media_local');

        $this->assertTrue(app(BookDao::class)->addBook([
            'isbn' => '9781234567890',
            'title' => 'Test Book',
            'genre' => 'Test',
            'author' => 'Test Author',
            'harga' => 1000,
            'tahun_terbit' => '2025-01-01',
            'status_loan' => 'Tersedia',
            'no_rak' => 'A1',
            'stok' => 5,
            'cover' => UploadedFile::fake()->image('cover.jpg'),
        ]));

        $book = Buku::query()->findOrFail('9781234567890');
        Storage::disk('media_local')->assertExists('bookCover/'.$book->Cover);
        $this->assertStringEndsWith('/bookCover/'.$book->Cover, $book->cover_url);
    }

    private function createBook(): Buku
    {
        return Buku::query()->create([
            'ISBN' => '9781234567890',
            'Judul' => 'Test Book',
            'Genre' => 'Test',
            'Author' => 'Test Author',
            'Harga' => 1000,
            'Tahun_terbit' => '2025-01-01',
            'Status_loan' => 'Tersedia',
            'No_rak' => 'A1',
            'Stok' => 5,
            'Cover' => 'default.jpg',
        ]);
    }
}
