<?php

namespace App\Http\Requests\Request;

use App\Enums\UserRole;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\User;
use Illuminate\Validation\Rules\Enum;



class UserStore extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true ;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'login' => 'required|string|max:255|unique:users,login',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:2',
            'role' => ['required', new Enum(UserRole::class)],
        ];
    }

    public function messages(): array{
        return [
            'name.required'     => 'Заполните имя пользователя',
            'login.required'    => 'Укажите логин',
            'login.unique'      => 'Этот логин уже занят',
            'email.required'    => 'Укажите электронную почту',
            'email.email'       => 'Введите корректный email адрес',
            'email.unique'      => 'Пользователь с такой почтой уже существует',
            'password.required' => 'Введите пароль',
            'password.min'      => 'Пароль должен быть не менее 3 символов',
            'role.required'     => 'Выберите роль',
        ];
    }
}
