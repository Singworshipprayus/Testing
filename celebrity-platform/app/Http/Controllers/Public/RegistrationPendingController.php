<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegistrationPendingController extends Controller
{
    public function show(Request $request)
    {
        return view('public.registration-pending', [
            'email' => $request->query('email'),
            'adminEmail' => config('app.admin_contact_email'),
        ]);
    }
}
