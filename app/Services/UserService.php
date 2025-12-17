<?php

namespace App\Services;

use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UserService
{
    public function list(): Collection
    {
        $Users = User::all();

        return $Users;
    }

    public function details(int $id): User
    {
        return User::findOrFail($id);
    }

    public function create(array $data): User
    {
        return User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'] ?? null,
            'phone_number' => $data['phone_number'] ?? null,
            'alternate_phone_number' => $data['alternate_phone_number'] ?? null,
            'type' => UserType::from((int) $data['type'])->value,
            'status' => UserStatus::from((int) $data['status'])->value,
            'password' => Hash::make($data['password']),
        ]);
    }

    public function update(int $id, array $data): User
    {
        $user = User::findOrFail($id);

        $updateData = [
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'] ?? null,
            'phone_number' => $data['phone_number'] ?? null,
            'alternate_phone_number' => $data['alternate_phone_number'] ?? null,
            'type' => UserType::from((int) $data['type'])->value,
            'status' => UserStatus::from((int) $data['status'])->value,
        ];

        if (! empty($data['password'])) {
            $validate1 = Validator::make(
                ['password' => $data['password']],
                ['password' => ['required', Password::min(8)->numbers()->letters()->mixedCase()->symbols()]]
            );

            if ($validate1->fails()) {
                throw new \Illuminate\Validation\ValidationException($validate1);
            }

            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return $user;
    }

    public function delete(int $id): bool
    {
        $user = User::findOrFail($id);

        return (bool) $user->delete();
    }
}
