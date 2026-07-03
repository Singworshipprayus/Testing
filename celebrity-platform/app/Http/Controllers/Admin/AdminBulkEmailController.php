<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\EmailProducer;

class AdminBulkEmailController extends Controller
{
    /**
     * Show bulk email composer
     */
    public function create()
    {
        return view('admin.emails.compose');
    }

    /**
     * Send bulk emails
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'body'    => ['required', 'string'],
            'emails'  => ['required', 'string'],
        ]);

        // Split emails (newline / comma safe)
        $emails = collect(preg_split('/[\r\n,]+/', $data['emails']))
            ->map(fn ($e) => trim($e))
            ->filter(fn ($e) => filter_var($e, FILTER_VALIDATE_EMAIL))
            ->unique();

        foreach ($emails as $email) {
            EmailProducer::system([
                'to_email'  => $email,
                'to_name'   => null,
                'subject'   => $data['subject'],
                'body_html' => nl2br(e($data['body'])),
            ]);
        }

        return back()->with('success', 'Emails queued successfully.');
    }
}
