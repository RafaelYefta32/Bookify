<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Dao\BookDao;
use App\Models\Buku;
use Illuminate\Support\Facades\Session;

class BookController extends Controller
{
    protected $bookDao;
    protected $buku;

    public function __construct(BookDao $bookDao){
        $this->bookDao = $bookDao;
        $this->buku = new Buku();
    }

    function addBook(Request $request){
        Session::flash('judul',$request->judul);
        $request->validate([
            'isbn'=>'required|unique:tbbuku,ISBN|min:13|numeric|min:0',
            'title'=>'required',
            'genre'=>'required',
            'author'=>'required',
            'harga'=>'required|numeric|min:0',
            'tahun_terbit'=>'required',
            'status_loan'=>'required',
            'no_rak'=>'required',
            'stok'=>'required|numeric|min:0',
            'cover'=>'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'isbn.required'=>'ISBN wajib diisi',
            'title.required'=>'Judul wajib diisi',
            'genre.required'=>'Genre wajib diisi',
            'author.required'=>'Author wajib diisi',
            'harga.required'=>'Harga buku wajib diisi',
            'tahun_terbit.required'=>'Tahun terbit buku wajib diisi',
            'status_loan.required'=>'Status pinjaman buku wajib diisi',
            'no_rak.required'=>'Nomor Rak buku wajib diisi',
            'stok.required'=>'Stok buku wajib diisi',
            'cover.required'=>'Cover wajib diisi',
        ]);

        $data = [
            'isbn' => $request->isbn,
            'title' => $request->title,
            'genre' => $request->genre,
            'author' => $request->author,
            'harga' => $request->harga,
            'tahun_terbit' => $request->tahun_terbit,
            'status_loan' => $request->status_loan,
            'no_rak' => $request->no_rak,
            'stok' => $request->stok,
            'cover' => $request->cover
        ];

        $book = $this->bookDao->addBook($data);

        // $buku = $this->buku->all();
        // dd($buku);
        if($book){
            return redirect('/Product/product_crud')->with('success', 'Berhasil menambahkan buku');
        } else {
            return redirect('/Product/product_crud')->withErrors('Gagal menambahkan buku');
        }
    }

    function updateBook(Request $request){
        $request->validate([
            'isbn'=>'required|unique:tbbuku,ISBN|min:13|max:13',
            'title'=>'required',
            'genre'=>'required',
            'author'=>'required',
            'harga'=>'required|numeric|min:0',
            'tahun_terbit'=>'required',
            'status_loan'=>'required',
            'no_rak'=>'required',
            'stok'=>'required|numeric|min:0',
            'cover'=>'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'isbn.required'=>'ISBN wajib diisi',
            'title.required'=>'Judul wajib diisi',
            'genre.required'=>'Genre wajib diisi',
            'author.required'=>'Author wajib diisi',
            'harga.required'=>'Harga buku wajib diisi',
            'tahun_terbit.required'=>'Tahun terbit buku wajib diisi',
            'status_loan.required'=>'Status pinjaman buku wajib diisi',
            'no_rak.required'=>'Nomor Rak buku wajib diisi',
            'stok.required'=>'Stok buku wajib diisi',
            'cover.required'=>'Cover wajib diisi',
        ]);

        $data = [
            'isbn' => $request->isbn,
            'title' => $request->title,
            'genre' => $request->genre,
            'author' => $request->author,
            'harga' => $request->harga,
            'tahun_terbit' => $request->tahun_terbit,
            'status_loan' => $request->status_loan,
            'no_rak' => $request->no_rak,
            'stok' => $request->stok,
            'cover' => $request->cover
        ];

        $book = $this->bookDao->updateBook($data);

        // $buku = $this->buku->all();
        if($book){
            return redirect('/Product/product_crud')->with('success', 'Berhasil mengupdate buku');
        } else {
            return redirect('/Product/product_crud')->withErrors('Gagal mengupdate buku');
        }
    }

    function deleteBook($id){
        $book = $this->bookDao->deleteBook($id);

        if($book){
            return redirect('/Product/product_crud')->with('success', 'Berhasil menghapus buku');
        } else {
            return redirect('/Product/product_crud')->withErrors('Gagal menghapus buku');
        }
    }
}
