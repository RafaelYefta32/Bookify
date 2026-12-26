<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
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

    public function addLoan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'isbn' => ['required', 'string', 'exists:tbbuku,ISBN'],
        ]);
        $borrowDate = Carbon::today();

        $data = [
            'id_user' => Auth::id(),
            'isbn' => $validated['isbn'],
            'borrow_date' => $borrowDate->toDateString(),
            'max_date' => $borrowDate->copy()->addDays(7)->toDateString(),
            'return_date' => null,
            'status' => 'On-going',
        ];

        $loan = $this->loanDao->addLoan($data);

        $isAdmin = Auth::user()->user_type === 'admin';
        $destination = $isAdmin ? '/Activities/borrow' : '/Borrow/borrow';

        if ($loan) {
            return redirect($destination)->with(
                'success',
                $isAdmin ? 'Berhasil Menambah Pinjaman' : 'Berhasil Meminjam Buku'
            );
        }

        $failureDestination = $isAdmin ? '/Activities/borrow' : '/Home/home';

        return redirect($failureDestination)->withErrors(
            $isAdmin ? 'Gagal Menambah Pinjaman' : 'Gagal Meminjam Buku'
        );
    }

    public function editLoan(string $id): RedirectResponse
    {
        $loan = $this->loanDao->editLoan($id);
        // dd($id);
        if ($loan){
            return redirect('/Activities/borrow')->with('success', 'Berhasil Mengubah Pinjaman');
        } else {
            return redirect('/Activities/borrow')->withErrors( 'Gagal Menambah Pinjaman');
        }
    }

}
