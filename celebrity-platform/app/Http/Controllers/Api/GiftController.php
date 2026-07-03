<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gift;
use App\Models\PaymentDetail;
use App\Models\PaymentMethod;
use App\Models\SupportTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class GiftController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'campaign_id'        => ['nullable', 'exists:campaigns,id'],
            'donor_name'         => ['required', 'string', 'max:255'],
            'emoji'              => ['nullable', 'string', 'max:10'],
            'message'            => ['nullable', 'string', 'max:1000'],
            'visibility'         => ['required', 'in:public,private'],
            'amount'             => ['required', 'numeric', 'min:1'],
            'payment_method_id'  => ['required', 'exists:payment_methods,id'],
            'payment_detail_id'  => ['required', 'exists:payment_details,id'],
            'reference'          => ['required', 'string', 'max:255'],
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
                'support_type'      => 'gift',
                'amount'            => $data['amount'],
                'currency'          => 'USD',
                'payment_method_id' => $method->id,
                'payment_detail_id' => $detail->id,
                'reference'         => $data['reference'],
                'status'            => 'pending',
            ]);

            Gift::create([
                'support_transaction_id' => $ledger->id,
                'campaign_id'            => $data['campaign_id'] ?? null,
                'donor_name'             => $data['donor_name'],
                'emoji'                  => $data['emoji'] ?? null,
                'message'                => $data['message'] ?? null,
                'visibility'             => $data['visibility'],
            ]);

            return response()->json([
                'ok'      => true,
                'message' => 'Gift submitted and pending verification.',
            ], 201);
        });
    }
}
