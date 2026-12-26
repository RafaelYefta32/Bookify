<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Dao\OrderDao;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    //
    protected $orderDao;

    public function __construct(OrderDao $orderDao){
        $this->orderDao = $orderDao;
    }

    function addOrder(Request $request){
        Session::flash('alamat',$request->alamat);
        $request->validate([
            'alamat' => ['required', 'string', 'max:50'],
            'payment' => ['required'],
            'delivery' => ['required']
        ]);

        $data = [
            'id_keranjang' => $request->id_keranjang,
            'alamat' => $request->alamat,
            'metode_kirim' => $request->delivery,
            'metode_bayar' => $request->payment,
        ];

        $order = $this->orderDao->addOrder($data);

        if ($order){
            return redirect("/Order/order")->with('success', "Berhasil melakukan pemesanan");
        } else {
            return redirect("/Order/order")->withErrors( "Gagal melakukan pemesanan");
        }
    }

    function updateOrder(Request $request){

        $data = [
            'id_pemesanan' => $request->id_pemesanan,
            'status' => $request->status,
            'tanggal' => now()->format("Y-m-d")
        ];

        $order = $this->orderDao->updateOrder($data);

        if ($order){
            return redirect('/Activities/orders')->with('success', 'Berhasil mengupdate order');
        } else {
            return redirect('/Activities/orders')->withErrors('Berhasil mengupdate order');
        }
    }
}
