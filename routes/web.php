<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\LoanController;
use App\Models\Pemesanan;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Buku;
use App\Models\Pesan;
use App\Models\Keranjang;
use App\Models\Denda;
use App\Models\Pinjaman;

Route::get('/', function () {
    return view('auth/login');
});

Route::middleware(['auth', 'verified'])->group(function (){
    Route::get('/Home/home', function () {
        $loans = DB::table('viewPinjamanUser')
            ->where('email', Auth::user()->email)
            ->where('Status', 'On-going')->first();
        return view('Home/home', compact('loans'));
    })->name('home');

    Route::get('/Shop/shop', function () {
        $loans = DB::table('viewPinjamanUser')
            ->where('email', Auth::user()->email)
            ->where('Status', 'On-going')->first();

        $buku = DB::table('tbbuku');
    
        if (request()->has('search')) {
            $search = request('search');
            $buku->where(function ($query) use ($search) {
                $query->where('Judul', 'like', '%' . $search . '%')
                      ->orWhere('Genre', 'like', '%' . $search . '%')
                      ->orWhere('Author', 'like', '%' . $search . '%');
            });
        }
    
        return view('Shop/shop', [
            'buku' => $buku->paginate(8),
            'loans' =>$loans
        ]);    
    })->name('shop');

    Route::get('/About/aboutPage', function () {
        return view('About/aboutPage');
    })->name('about');

    Route::get('/Contact/contact', function () {
        $pesan = DB::table('tbpesan')->where('ID_User', Auth::user()->id)->paginate(5);
        return view('Contact/contact', compact('pesan'));
    })->name('contact');

    Route::get('/Order/order', function () {
        $krj = Keranjang::where("ID_User", Auth::user()->id)->first();
        $orders = DB::table('vieworderusers')
                    ->where("ID_Keranjang",$krj->ID_Keranjang)
                    ->paginate(5);

        return view('Order/order', compact('orders'));
    })->name('order');

    Route::any('/Order/orderDetail/', function (Request $request) {
        $orders = Pemesanan::where('ID_Pemesanan', $request->id)->first();
        return view('Order/orderDetail', compact('orders'));
    })->name('orderDetail');

    Route::get('/Borrow/borrow', function () {
        $loans = DB::table('viewPinjamanUser')->where('email', Auth::user()->email)->paginate(5);
        return view('Borrow/borrow',compact('loans'));
    })->name('borrow');
    Route::get('/Cart/cart', function () {
        return view('Cart/cart');
    })->name('borrow');
    Route::get('/Checkout/checkout', function () {
        return view('Checkout/checkout');
    })->name('borrow');
    Route::get('/Profile/profile', function () {
        return view('Profiles/profile');
    })->name('profile');

    // Admin Page
    Route::get('/Dashboard/dashboard', function () {
        $orders = DB::table('vieworderusers')->where('Status', 'pending');

        $users = DB::table('tbuser')
            ->where('user_type', 'user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('Admin/Dashboard/dashboard', [
            'orders' => $orders->paginate(5),
            'users' =>$users
        ]);
    })->name('dashboard');

    Route::get('/User/user', function () {
        $users = DB::table('tbuser');
    
        if (request()->has('search')) {
            $search = request('search');
            $users->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
    
        return view('Admin/User/user', [
            'users' => $users->paginate(5),
        ]);
    })->name('user_crud');

    Route::get('/Product/product_crud', function () {
        $books = DB::table('tbbuku');
    
        if (request()->has('search')) {
            $search = request('search');
            $books->where(function ($query) use ($search) {
                $query->where('Judul', 'like', '%' . $search . '%')
                      ->orWhere('Author', 'like', '%' . $search . '%')
                      ->orWhere('Genre', 'like', '%' . $search . '%');
            });
        }
    
        return view('Admin/Product/product_crud', [
            'books' => $books->paginate(8),
        ]);
    })->name('product_crud');

    Route::get('/Message/message', function () {
        $pesan = DB::table('viewUserPesan');
    
        if (request()->has('search')) {
            $search = request('search');
            $pesan->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
    
        return view('Admin/Message/message', [
            'pesan' => $pesan->paginate(5),
        ]);
    })->name('product_crud');

    Route::get('/Activities/orders', function () {
        $orders = DB::table('vieworderusers');
    
        if (request()->has('search')) {
            $search = request('search');
            $orders->where(function ($query) use ($search) {
                $query->where('Nama', 'like', '%' . $search . '%')
                      ->orWhere('Email', 'like', '%' . $search . '%');
            });
        }
    
        return view('Admin/Activities/ordercrud', [
            'orders' => $orders->paginate(5),
        ]);
    })->name('order_crud');
    
    
    Route::get('/Activities/borrow', function(){
        $loans = DB::table('viewPinjamanUser');
    
        if (request()->has('search')) {
            $search = request('search');
            $loans->where(function ($query) use ($search) {
                $query->where('Judul', 'like', '%' . $search . '%')
                      ->orWhere('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
            });
        }
    
        return view('Admin/Activities/borrowcrud', [
            'loans' => $loans->paginate(5),
        ]);
    })->name('borrow_crud');

    Route::get('/Profile/admin_profile', function(){
        return view('Admin/Profile/admin_profile');
    })->name('profile_admin');
});

Route::any('/book/addBook', [BookController::class, 'addBook']);
Route::any('/book/updateBook', [BookController::class, 'updateBook']);
Route::delete('/book/deleteBook/{id}', [BookController::class, 'deleteBook']);

Route::post('/loan/addLoan', [LoanController::class, 'addLoan']);
Route::post('/loan/editLoan/{id}', [LoanController::class, 'editLoan']);

Route::any('/profile/edit', [ProfileController::class, 'updateUser'])->name('profile.update');
Route::any('/profile/add', [ProfileController::class, 'addUser'])->name('profile.add');
Route::any('/profile/delete/{id}/{email}', [ProfileController::class, 'deleteUser'])->name('profile.delete');

Route::any('/contact/addMessage', [ContactController::class, 'addMessage'])->name('message.add');
Route::any('/contact/updateMessage', [ContactController::class, 'updateMessage'])->name('message.update');

Route::any('/cart/addCart', [CartController::class, 'addCart'])->name('cart.add');
Route::any('/cart/deleteCart', [CartController::class, 'deleteCart'])->name('cart.delete');
Route::any('/cart/updateCart', [CartController::class, 'updateCart'])->name('cart.update');

Route::any('/order/addOrder', [OrderController::class, 'addOrder'])->name('order.add');
Route::any('/order/updateOrder', [OrderController::class, 'updateOrder'])->name('order.update');



require __DIR__.'/auth.php';
