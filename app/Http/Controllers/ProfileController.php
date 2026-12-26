<?php

namespace App\Http\Controllers;

// use App\Http\Requests\ProfileUpdateRequest;
// use Illuminate\Http\RedirectResponse;
// use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Dao\UserDao;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use App\Models\Keranjang;

class ProfileController extends Controller
{

    protected $userDao;

    public function __construct(UserDao $userDao, private MediaStorage $mediaStorage){
        $this->userDao = $userDao;
    }

    function addUser(Request $request){
        Session::flash('name',$request->name);
        Session::flash('phone_number',$request->phone_number);
        Session::flash('email',$request->email);
        $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'phone_number' => ['required', 'numeric', 'digits_between:12,15', 'min:0'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:50', 'unique:'.User::class],
            'profile_picture' => ['sometimes', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'password' => ['required', 'min:8', 'confirmed'],
            'user_type' => ['sometimes', 'in:user,admin'],
        ]);

        $profilePicture = $request->file('profile_picture');
        $imageName = $profilePicture !== null
            ? $this->mediaStorage->store($profilePicture, 'profilePicture')
            : 'defaultpp.jpg';

        $user = DB::transaction(function () use ($request, $imageName): User {
            $user = User::create([
                'name' => $request->name,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'Image' => $imageName,
                'user_type' => $request->input('user_type', 'user'),
            ]);

            Keranjang::create([
                'ID_Keranjang' => app(\App\Support\SequentialIdGenerator::class)->next('cart', 'C-'),
                'ID_User' => $user->id,
            ]);

            return $user;
        });

        event(new Registered($user));

        return redirect('/User/user')->with('success', 'Berhasil Menambahkan User');
    }

    function updateUser(Request $request)
    {
        if ($request->email == Auth::user()->email){
            $request->validate([
                'name' => ['sometimes', 'max:50'],
                'phone_number'=> ['sometimes', 'numeric', 'digits_between:12,15', 'min:0'],
                'profile_picture' => ['sometimes', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            ]);
        } else {

            $request->validate([
                'name' => ['sometimes', 'max:50'],
                'email' => ['sometimes', 'string', 'lowercase', 'email', 'max:50', 'unique:'.User::class],
                'phone_number'=> ['sometimes', 'numeric', 'digits_between:12,15', 'min:0'],
                'profile_picture' => ['sometimes', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            ]);
        }

        $data = [
            'id' => $request->id,
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'email' => $request->email,
            'image' => $request-> profile_picture
        ];

        $user = $this->userDao->updateUser($data);

        if ($user){
            if(Auth::user()->user_type == 'admin'){
                return redirect()->back()->with('success', 'Berhasil Update User');
            } else {
                return redirect()->back()->with('success', 'Berhasil Update User');
            }
        } else {
            return redirect()->back()->withErrors('Gagal mengupdate user');
        }
    }

    /**
     * Delete the user's account.
     */
    public function deleteUser($id, $email)
    {
        $user = $this->userDao->deleteUser($id, $email);

        if($user){
            return redirect('/User/user')->with('success', 'Berhasil Menghapus User');
        } else {
            return redirect('/User/user')->withErrors('Gagal menghapus user');
        }
    }
}
