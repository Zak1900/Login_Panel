<?php

namespace App\Http\Requests\Request;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequestUser extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = $this->route('id');
        return [
            'name'     => 'required|string|max:255',
            'login'    => 'required|string|max:255|unique:users,login,' . $userId,
            'email'    => 'required|string|email|max:255|unique:users,email,' . $userId,
            'password' => 'nullable|string|min:3',
            'role'     => ['required', new Enum(UserRole::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Имя пользователя обязательно для заполнения',
            'login.required' => 'Логин обязателен для заполнения',
            'login.unique'   => 'Этот логин уже занят другим пользователем',
            'email.required' => 'Укажите электронную почту',
            'email.email'    => 'Введите корректный email',
            'email.unique'   => 'Этот email уже используется',
            'password.min'   => 'Новый пароль должен быть не менее 3 символов',
            'role.required'  => 'Укажите роль',
        ];
    }
}

