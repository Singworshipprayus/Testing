<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SupportTransaction;
use App\Models\Subscription;
use App\Models\PaymentMethod;
use App\Models\PaymentDetail;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function index()
    {
        return view('public.subscription.index', [
            'campaigns' => Campaign::active()->latest()->get(),
            'paymentMethods' => PaymentMethod::active()
                ->with(['details' => fn ($q) => $q->where('is_active', true)])
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subscriber_name'   => ['required', 'string', 'max:255'],
            'amount'            => ['required', 'numeric', 'min:1'],
            'currency'          => ['required', 'string', 'max:10'],
            'interval'          => ['required', 'in:monthly,yearly'],
            'campaign_id'       => ['nullable', 'exists:campaigns,id'],
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'payment_detail_id' => ['nullable', 'exists:payment_details,id'],
            'reference'         => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $method = PaymentMethod::where('id', $data['payment_method_id'])
            ->where('is_active', true)
            ->first();

        if (! $method) {
            return response()->json([
                'ok' => false,
                'error' => 'Selected payment method is inactive.',
            ], 422);
        }

        if (! empty($data['payment_detail_id'])) {
            $detail = PaymentDetail::where('id', $data['payment_detail_id'])
                ->where('is_active', true)
                ->first();

            if (! $detail || $detail->payment_method_id !== $method->id) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Invalid payment detail selection.',
                ], 422);
            }
        }

        $currency = strtoupper($data['currency']);
        $now = Carbon::now();

        $tx = SupportTransaction::create([
            'user_id'           => Auth::id(),
            'support_type'      => 'subscription',
            'amount'            => $data['amount'],
            'currency'          => $currency,
            'payment_method_id' => $method->id,
            'payment_detail_id' => $data['payment_detail_id'] ?? null,
            'reference'         => $data['reference'] ?? null,
            'status'            => 'pending',
        ]);

        $subscription = Subscription::create([
            'support_transaction_id' => $tx->id,
            'user_id'                => Auth::id(),
            'subscriber_name'        => $data['subscriber_name'],
            'campaign_id'            => $data['campaign_id'] ?? null,
            'amount'                 => $data['amount'],
            'currency'               => $currency,
            'interval'               => $data['interval'],
            'status'                 => 'paused',
            'starts_at'              => $now,
            'next_charge_at'         => $data['interval'] === 'monthly'
                ? $now->copy()->addMonth()
                : $now->copy()->addYear(),
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Subscription submitted successfully and is awaiting verification.',
            'subscription' => [
                'id' => $subscription->id,
                'status' => $subscription->status,
            ],
        ], 201);
    }
}
