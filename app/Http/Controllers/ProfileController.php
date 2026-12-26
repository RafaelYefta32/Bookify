<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Dao\UserDao;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use App\Models\Keranjang;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{

    protected $userDao;

    public function __construct(UserDao $userDao, private MediaStorage $mediaStorage){
        $this->userDao = $userDao;
    }

    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        Auth::logout();
        $user->delete();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function addUser(Request $request){
        abort_unless(Auth::user()?->user_type === 'admin', 403);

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

    public function updateUser(Request $request)
    {
        $currentUser = Auth::user();
        abort_unless($currentUser !== null, 401);

        if ($request->email == $currentUser->email){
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
            'id' => $currentUser->user_type === 'admin'
                ? $request->input('id', $currentUser->id)
                : $currentUser->id,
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
        abort_unless(Auth::user()?->user_type === 'admin', 403);

        $user = $this->userDao->deleteUser($id, $email);

        if($user){
            return redirect('/User/user')->with('success', 'Berhasil Menghapus User');
        } else {
            return redirect('/User/user')->withErrors('Gagal menghapus user');
        }
    }
}
