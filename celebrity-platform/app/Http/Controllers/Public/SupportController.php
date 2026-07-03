<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    /**
     * Show support page
     */
    public function index()
    {
        return view('public.support.index', [
            'campaigns' => Campaign::where('is_active', true)->get(),
            'methods'   => PaymentMethod::where('is_active', true)
                                ->with(['details' => function ($q) {
                                    $q->where('is_active', true);
                                }])->get(),
        ]);
    }

    /**
     * Store support (donation)
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'campaign_id'        => ['required', 'exists:campaigns,id'],
            'payment_method_id'  => ['required', 'exists:payment_methods,id'],
            'payment_detail_id'  => ['nullable', 'exists:payment_details,id'],
            'donor_name'         => ['required', 'string', 'max:255'],
            'donor_email'        => ['nullable', 'email'],
            'amount'             => ['required', 'numeric', 'min:1'],
            'currency'           => ['required', 'string', 'max:10'],
            'reference'          => ['nullable', 'string', 'max:255'],
        ]);

        Donation::create([
            'campaign_id'        => $data['campaign_id'],
            'user_id'            => auth()->id(), // null for guest
            'payment_method_id'  => $data['payment_method_id'],
            'payment_detail_id'  => $data['payment_detail_id'] ?? null,
            'donor_name'         => $data['donor_name'],
            'donor_email'        => $data['donor_email'] ?? null,
            'amount'             => $data['amount'],
            'currency'           => $data['currency'],
            'reference'          => $data['reference'] ?? null,
            'status'             => 'pending',
        ]);

        return back()->with('success', 'Support submitted successfully.');
    }
}
