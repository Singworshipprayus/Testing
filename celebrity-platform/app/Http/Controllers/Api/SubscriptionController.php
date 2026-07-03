<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\SupportTransaction;
use App\Models\PaymentDetail;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subscriber_name'    => ['required', 'string', 'max:255'],
            'campaign_id'        => ['nullable', 'exists:campaigns,id'],
            'amount'             => ['required', 'numeric', 'min:1'],
            'currency'           => ['required', 'string', 'max:10'],
            'interval'           => ['required', 'in:monthly,yearly'],
            'payment_method_id'  => ['required', 'exists:payment_methods,id'],
            'payment_detail_id'  => ['required', 'exists:payment_details,id'],
            'reference'          => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok'     => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $method = PaymentMethod::active()->findOrFail($data['payment_method_id']);
        $detail = PaymentDetail::active()->findOrFail($data['payment_detail_id']);

        if ((int) $detail->payment_method_id !== (int) $method->id) {
            return response()->json([
                'ok'     => false,
                'errors' => ['payment_detail_id' => ['Invalid payment detail selected']],
            ], 422);
        }

        return DB::transaction(function () use ($data, $method, $detail) {

            $ledger = SupportTransaction::create([
                'user_id'           => Auth::id(),
                'support_type'      => 'subscription',
                'amount'            => $data['amount'],
                'currency'          => strtoupper($data['currency']),
                'payment_method_id' => $method->id,
                'payment_detail_id' => $detail->id,
                'reference'         => $data['reference'],
                'status'            => 'pending',
            ]);

            Subscription::create([
                'support_transaction_id' => $ledger->id,
                'user_id'                => Auth::id(),
                'subscriber_name'        => $data['subscriber_name'],
                'campaign_id'            => $data['campaign_id'] ?? null,
                'amount'                 => $data['amount'],
                'currency'               => strtoupper($data['currency']),
                'interval'               => $data['interval'],
                'status'                 => 'pending',
            ]);

            return response()->json([
                'ok'      => true,
                'message' => 'Subscription submitted and pending verification.',
            ], 201);
        });
    }
}
