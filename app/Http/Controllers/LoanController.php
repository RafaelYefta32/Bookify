<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Dao\LoanDao;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    //
    protected $loanDao;

    public function __construct(LoanDao $loanDao){
        $this->loanDao = $loanDao;
    }

    function addLoan(Request $request){
        $data = [
            'id_user' => $request->id_user,
            'isbn' => $request->isbn,
            'borrow_date' => \Carbon\Carbon::now()->format('Y-m-d'),
            'max_date' => \Carbon\Carbon::now()->addDays(7)->format('Y-m-d'),
            'return_date' => Null,
            'status' => "On-going"
        ];

        $loan = $this->loanDao->addLoan($data);

        if ($loan){
            if(Auth::user()->user_type == 'admin'){
                return redirect('/Activities/borrow')->with('success', 'Berhasil Menambah Pinjaman');
            } else {
                return redirect('/Borrow/borrow')->with('success', 'Berhasil Meminjam Buku');
            }
        } else {
            if(Auth::user()->user_type == 'admin'){
                return redirect('/Activities/borrow')->withErrors( 'Gagal Menambah Pinjaman');
            } else {
                return redirect('/Home/home')->withErrors( 'Gagal Meminjam Buku');
            }
        }
    }

    function editLoan($id){
        $loan = $this->loanDao->editLoan($id);
        // dd($id);
        if ($loan){
            return redirect('/Activities/borrow')->with('success', 'Berhasil Mengubah Pinjaman');
        } else {
            return redirect('/Activities/borrow')->withErrors( 'Gagal Menambah Pinjaman');
        }
    }

}
