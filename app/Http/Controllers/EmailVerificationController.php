<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

class EmailVerificationController extends Controller
{
  public function index(Request $request): View|RedirectResponse
  {
    if ($request->user()->hasVerifiedEmail()) {
      return redirect()->intended(route('dashboard', false));
    }

    return view('auth.verify-email');
  }

  public function verify(EmailVerificationRequest $request)
  {
    $request->fulfill();

    return redirect()->intended(route('dashboard', false));
  }

  public function resend(Request $request)
  {
    if ($request->user()->hasVerifiedEmail()) {
      return redirect()->intended(route('dashboard', false));
    }

    $request->user()->sendEmailVerificationNotification();
    return back()->with('status', 'verification-link-sent');
  }
}
