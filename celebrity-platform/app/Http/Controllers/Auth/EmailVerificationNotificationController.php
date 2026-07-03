<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Config;
use App\Services\EmailProducer;

class EmailVerificationNotificationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', false));
        }

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(
                Config::get('auth.verification.expire', 60)
            ),
            [
                'id'   => $user->getKey(),
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        EmailProducer::critical([
            'to_email'   => $user->email,
            'to_name'    => $user->name,
            'subject'    => 'Verify your email address',
            'body_html'  => view('emails.auth.verify-email', [
                'user' => $user,
                'url'  => $verificationUrl,
            ])->render(),
            'body_text'  => null,
        ]);

        return back()->with('status', 'verification-link-sent');
    }
}
