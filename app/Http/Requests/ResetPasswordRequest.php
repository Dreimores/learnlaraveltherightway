<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules\Password;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Override;

class ResetPasswordRequest extends FormRequest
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
      'token'    => ['required', 'string'],
      'email'    => ['required', 'email'],
      'password' => ['required', 'confirmed', Password::defaults()],

    ];
  }

  #[Override]
  public function messages()
  {
    return [
      'email.required'     => 'Please enter your email address.',
      'email.email'        => 'Please enter a valid email address.',
      'password.required'  => 'Please enter your new password.',
      'password.confirmed' => 'The password confirmation does not match.',
    ];
  }
}
