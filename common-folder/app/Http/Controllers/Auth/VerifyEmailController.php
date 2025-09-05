<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
   public function __invoke(EmailVerificationRequest $request): RedirectResponse
{
    if ($request->user()->hasVerifiedEmail()) {
        return $this->redirectBasedOnRole($request);
    }

    if ($request->user()->markEmailAsVerified()) {
        event(new Verified($request->user()));
    }

    return $this->redirectBasedOnRole($request);
}

private function redirectBasedOnRole(EmailVerificationRequest $request): RedirectResponse
{
    $user = $request->user();

    if ($user->is_admin == 1) {
        return redirect()->intended('/admin');
    } elseif ($user->is_admin == 2) {
        return redirect()->intended('/hospital/dashboard');
    } else {
        return redirect()->intended('/');
    }
}
}
