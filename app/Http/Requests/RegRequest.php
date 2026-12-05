<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegRequest extends FormRequest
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
        return [
            'fullname' => 'required',
            'login' => 'required|unique:users,login|min:6',
            'password' => 'required|min:8',
            'password_repeat' => 'required|same:password|min:8',
            'email' => 'required|unique:users,email',
            'phone' => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
            'required' => 'Это поле обязательно для заполнения',
            'unique' => 'Не уникально',
            'numeric' => 'Должны быть цифры',
            'login.min' => 'Минимум 6',
            'password.min' => 'Минимум 8',
        ];
    }
}
