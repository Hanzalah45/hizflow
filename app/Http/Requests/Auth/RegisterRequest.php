<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Concerns\NormalisesEmail;
use App\Rules\NotCommonPassword;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    use NormalisesEmail;

    public function authorize(): bool
    {
        return config('hizflow.signup_enabled') && ! config('hizflow.public_demo');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120', 'regex:/^[^<>{}\\[\\]\\\\\\/\\x00-\\x1F]+$/u'],
            'email' => ['required', 'email:rfc', 'max:190', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(10)->max(72)->letters()->numbers(), new NotCommonPassword],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'The name cannot contain the characters < > { } [ ] \ /.',
            'terms.accepted' => 'Please accept the terms and privacy policy to continue.',
            'email.unique' => __('This email cannot be used to create a new account. If it is yours, sign in or reset your password.'),
            'password.confirmed' => __('The two passwords do not match.'),
        ];
    }
}
