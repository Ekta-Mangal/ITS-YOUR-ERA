<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Route;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // adjust if you add auth
    }

    public function rules(): array
    {
        $routeName = Route::currentRouteName();
        $isCreate = $routeName === 'users.postadd';

        return [
            'id_edit' => 'nullable|integer|exists:users,id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'nullable|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'alternate_phone_number' => 'nullable|string|max:20',
            'type' => 'required|integer|in:1,2',
            'status' => 'required|integer|in:1,2,3',
            'password' => ($isCreate ? 'required' : 'nullable') . '|string|min:8',
        ];
    }
}
