<?php

namespace App\Http\Controllers\Supporter;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\PaymentMethod;

class SubscriptionController extends Controller
{
    /**
     * Show supporter subscription page
     */
    public function index()
    {
        return view('supporter.subscription.index', [
            'campaigns' => Campaign::active()->latest()->get(),
            'paymentMethods' => PaymentMethod::active()
                ->with(['details' => fn ($q) => $q->where('is_active', true)])
                ->get(),
        ]);
    }
}
