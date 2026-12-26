<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Session;
use App\Models\Keranjang;
use Illuminate\Support\Facades\DB;
use App\Support\SequentialIdGenerator;
use App\Support\MediaStorage;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request, MediaStorage $mediaStorage): RedirectResponse
    {
        // dd($request);
        Session::flash('name',$request->name);
        Session::flash('phone_number',$request->phone_number);
        Session::flash('email',$request->email);
        $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'phone_number'=>['required', 'numeric', 'digits_between:12,15', 'min:0'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:50', 'unique:'.User::class],
            'profile_picture' => ['sometimes', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $profilePicture = $request->file('profile_picture');
        $imageName = $profilePicture !== null
            ? $mediaStorage->store($profilePicture, 'profilePicture')
            : 'defaultpp.jpg';
        
        $user = DB::transaction(function () use ($request, $imageName): User {
            $user = User::create([
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'Image' => $imageName,
                'user_type' => $request->user_type,
            ]);

            Keranjang::create([
                'ID_Keranjang' => app(SequentialIdGenerator::class)->next('cart', 'C-'),
                'ID_User' => $user->id,
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);

        if ($request->user_type == 'user'){
            return redirect(route('home', absolute: false));
        } else {
            return redirect(route('dashboard', absolute: false));
        }
    }
}
