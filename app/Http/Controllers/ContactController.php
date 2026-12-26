<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesan;
use App\Dao\PesanDao;

use Illuminate\Support\Facades\Session;


class ContactController extends Controller
{
    //

    protected $pesanDao;

    public function __construct(PesanDao $pesanDao){
        $this->pesanDao = $pesanDao;
    }

    function addMessage(Request $request){
        Session::flash('subjek',$request->subjek);
        Session::flash('message',$request->message);
        $request->validate([
            'subjek' => ['required', 'string', 'max:45'],
            'message'=>['required', 'max:500'],
        ]);

        $data = [
            'subjek' => $request->subjek,
            'message' => $request->message
        ];

        $pesan = $this->pesanDao->addMessage($data);

        if ($pesan){
            return redirect('/Contact/contact')->with('success', "Berhasil Mengirim Pesan!");
        } else {
            return redirect('/Contact/contact')->withErrors("Gagal Mengirim Pesan");
        }
    }

    function updateMessage(Request $request){
        $request->validate([
            'reply'=>['required', 'max:500'],
        ]);

        $data = [
            "id_pesan" => $request->id_pesan,
            "reply" => $request->reply
        ];

        $pesan = $this->pesanDao->updateMessage($data);

        if ($pesan){
            return redirect('/Message/message')->with('success', "Berhasil Mengirim Balasan!");
        } else {
            return redirect('/Message/message')->withErrors("Gagal Mengirim Balasan");
        }
    }
}
