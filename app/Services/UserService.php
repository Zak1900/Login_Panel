<?php

namespace App\Services;

use App\Models\User;
use Exception;

class UserService
{
    public function createUser(array $data): User
    {
        $data['password'] = bcrypt($data['password']);
        return User::create($data);
    }

    public function updateUser(User $user, array $data): User
    {
        $user->name = $data['name'];
        $user->login = $data['login'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }

        $user->save();
        return $user;
    }

    public function deleteUser(User $user): void
    {
        if ($user->id === auth()->id()) {
            throw new Exception('Вы не можете удалить самого себя!');
        }

        $user->delete();
    }
}
