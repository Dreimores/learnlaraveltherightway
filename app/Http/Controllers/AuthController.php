<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
  public function showLoginform()
  {
    return view('auth.login');
  }

  public function showRegistrationForm()
  {
    return view('auth.register');
  }

  public function login(LoginRequest $request)
  {
    if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
      $request->session()->regenerate();

      return redirect()->intended(route('dashboard', false));
    }

    return back()
      ->withErrors(['email' => 'These credentials do not match to our records.'])
      ->withInput($request->except('password'));
  }

  public function register(RegisterRequest $request)
  {
    $validated = $request->validated();

    $user = User::create([
      'name'     => $validated['name'],
      'email'    => $validated['email'],
      'password' => Hash::make($validated['password']),
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect()->route('verification.notice');
  }

  public function logout(Request $request)
  {
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/');
  }
}
