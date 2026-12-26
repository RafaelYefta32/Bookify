<?php

namespace App\Dao;

use App\Models\Buku;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\DB;

class BookDao
{
    public function __construct(private MediaStorage $mediaStorage)
    {
    }

    public function addBook(array $book): bool
    {
        $cover = $book['cover'] ?? null;
        $filename = $cover !== null
            ? $this->mediaStorage->store($cover, 'bookCover')
            : 'default.jpg';

        Buku::query()->create([
            'ISBN' => $book['isbn'],
            'Judul' => $book['title'],
            'Genre' => $book['genre'],
            'Author' => $book['author'],
            'Harga' => $book['harga'],
            'Tahun_terbit' => $book['tahun_terbit'],
            'Status_loan' => $book['status_loan'],
            'No_rak' => $book['no_rak'],
            'Stok' => $book['stok'],
            'Cover' => $filename,
        ]);

        return true;
    }

    public function updateBook(array $book): bool
    {
        $buku = Buku::query()->where('ISBN', $book['isbn'])->first();
        if ($buku === null) {
            return false;
        }

        $oldCover = $buku->Cover;
        $newCover = $book['cover'] ?? null;
        $filename = $oldCover;

        if ($newCover !== null) {
            $filename = $this->mediaStorage->store($newCover, 'bookCover');
        }

        $updated = $buku->update([
            'Judul' => $book['title'],
            'Genre' => $book['genre'],
            'Author' => $book['author'],
            'Harga' => $book['harga'],
            'Tahun_terbit' => $book['tahun_terbit'],
            'Status_loan' => $book['status_loan'],
            'No_rak' => $book['no_rak'],
            'Stok' => $book['stok'],
            'Cover' => $filename,
        ]);

        if ($updated && $newCover !== null && $oldCover !== 'default.jpg') {
            $this->mediaStorage->delete('bookCover', $oldCover);
        }

        return $updated;
    }

    public function deleteBook(string $isbn): bool
    {
        $buku = Buku::query()->where('ISBN', $isbn)->first();
        if ($buku === null) {
            return false;
        }

        $hasLoans = DB::table('tbpinjaman')->where('ISBN', $isbn)->exists();
        $hasOrders = DB::table('tbpemesanan_detail')->where('ISBN', $isbn)->exists();
        if ($hasLoans || $hasOrders) {
            return false;
        }

        $deleted = $buku->delete();
        if ($deleted && $buku->Cover !== 'default.jpg') {
            $this->mediaStorage->delete('bookCover', $buku->Cover);
        }

        return $deleted;
    }
}
