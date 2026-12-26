<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Dao\CartDao;

class CartController extends Controller
{
    //

    protected $cartDao;

    public function __construct(CartDao $cartDao){
        $this->cartDao = $cartDao;
    }

    function addCart(Request $request){

        $data = [
            'ISBN' => $request->isbn,
            'jumlah' => $request->jumlah
        ];

        $cart = $this->cartDao->addCart($data);

        if ($cart){
            return redirect("/Cart/cart")->with('success', "Produk Ditambahkan ke Keranjang");
        } else {
            return redirect()->back()->withErrors("Gagal Menambahkan Produk ke Keranjang");
        }
    }

    function updateCart(Request $request){
        $selectedBooks = $request->input('books', []);
        $data = [
            'id_keranjang' => $request->id_keranjang,
            'isbn' => $selectedBooks
        ];

        $cart = $this->cartDao->updateCart($data);
        // dd($selectedBooks);

        if($cart){
            return redirect("/Checkout/checkout")->with('success', "Produk Berhasil di Checkout");
        } else {
            return redirect("/Cart/cart")->withErrors("Produk gagal di Checkout");
        }
    }

    function deleteCart(Request $request){

        $data = [
            'id_keranjang' => $request->id_keranjang,
            'isbn' => $request->isbn
        ];

        $cart = $this->cartDao->deleteCart($data);

        if ($cart){
            return redirect("/Cart/cart")->with('success', "Produk Dihapus dari Keranjang");
        } else {
            return redirect("/Cart/cart")->withErrors("Gagal Menghapus Produk dari Keranjang");
        }
    }
}
