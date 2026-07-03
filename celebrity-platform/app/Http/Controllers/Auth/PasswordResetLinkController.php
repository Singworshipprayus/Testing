<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use App\Services\EmailProducer;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->with('status', __('If the email exists, a reset link has been sent.'));
        }

        $token = Password::broker()->createToken($user);

        $resetUrl = URL::route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]);

        EmailProducer::critical([
            'to_email'  => $user->email,
            'to_name'   => $user->name,
            'subject'   => 'Reset Your Password',
            'body_html' => view('emails.auth.reset-password', [
                'user' => $user,
                'url'  => $resetUrl,
            ])->render(),
            'body_text' => null,
        ]);

        return back()->with('status', __('If the email exists, a reset link has been sent.'));
    }
}
