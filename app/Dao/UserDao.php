<?php

namespace App\Dao;

use App\Models\User;
use App\Support\MediaStorage;
use Illuminate\Support\Facades\DB;

class UserDao
{
    public function __construct(private MediaStorage $mediaStorage)
    {
    }

    public function updateUser(array $user): bool
    {
        $existingUser = User::query()->find($user['id']);
        if ($existingUser === null) {
            return false;
        }

        $oldImage = $existingUser->Image;
        $image = $user['image'] ?? null;
        $imageName = $oldImage;
        if ($image !== null) {
            $imageName = $this->mediaStorage->store($image, 'profilePicture');
        }

        $updated = $existingUser->update([
            'name' => $user['name'] ?? $existingUser->name,
            'phone_number' => $user['phone_number'] ?? $existingUser->phone_number,
            'email' => $user['email'] ?? $existingUser->email,
            'Image' => $imageName,
        ]);

        if ($updated && $image !== null && $oldImage !== 'defaultpp.jpg' && $oldImage !== $imageName) {
            $this->mediaStorage->delete('profilePicture', $oldImage);
        }

        return $updated;
    }

    public function deleteUser(int $id, string $email): bool
    {
        $user = User::query()->find($id);
        if ($user === null) {
            return false;
        }

        $hasLoans = DB::table('tbpinjaman')->where('ID_User', $id)->exists();
        $hasOrders = DB::table('vieworderusers')->where('Email', $email)->exists();
        if ($hasLoans || $hasOrders) {
            return false;
        }

        $image = $user->Image;
        $deleted = $user->delete();
        if ($deleted && $image !== 'defaultpp.jpg') {
            $this->mediaStorage->delete('profilePicture', $image);
        }

        return $deleted;
    }
}
