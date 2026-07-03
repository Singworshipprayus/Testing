<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SupportTransaction;
use App\Models\Gift;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class GiftController extends Controller
{
    public function index()
    {
        return view('public.gift.index');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'campaign_id'       => ['nullable', 'exists:campaigns,id'],

            'donor_name'        => ['required', 'string', 'max:255'],

            'amount'            => ['required', 'numeric', 'min:1'],

            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'payment_detail_id' => ['nullable', 'exists:payment_details,id'],

            'reference'         => ['required', 'string', 'max:255'],

            'emoji'             => ['nullable', 'string', 'max:10'],
            'message'           => ['nullable', 'string', 'max:1000'],
            'visibility'        => ['required', 'in:public,private'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok'     => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        return DB::transaction(function () use ($data) {

            $transaction = SupportTransaction::create([
                'user_id'           => Auth::id(),
                'support_type'      => 'gift',
                'amount'            => $data['amount'],
                'currency'          => 'USD', // 🔒 HARD-CODED
                'payment_method_id' => $data['payment_method_id'],
                'payment_detail_id' => $data['payment_detail_id'] ?? null,
                'reference'         => $data['reference'],
                'status'            => 'pending',
            ]);

            Gift::create([
                'support_transaction_id' => $transaction->id,
                'campaign_id'            => $data['campaign_id'] ?? null,
                'donor_name'             => $data['donor_name'],
                'emoji'                  => $data['emoji'] ?? null,
                'message'                => $data['message'] ?? null,
                'visibility'             => $data['visibility'],
            ]);

            return response()->json([
                'ok'      => true,
                'message' => 'Gift submitted successfully and awaiting verification.',
            ], 201);
        });
    }
}
