<?php

namespace App\Http\Controllers\Supporter;

use App\Http\Controllers\Controller;
use App\Models\MerchItem;
use App\Models\PaymentMethod;

class MerchController extends Controller
{
    /**
     * Show supporter merch store
     */
    public function index()
    {
        return view('supporter.merch.index', [
            'items' => MerchItem::where('is_active', true)->latest()->get(),
            'paymentMethods' => PaymentMethod::active()
                ->with(['details' => fn ($q) => $q->where('is_active', true)])
                ->get(),
        ]);
    }
}
