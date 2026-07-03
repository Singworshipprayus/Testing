<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MerchItem;
use App\Models\MerchOrder;
use App\Models\SupportTransaction;
use App\Models\PaymentMethod;
use App\Models\PaymentDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MerchController extends Controller
{
    /**
     * Display public merch store
     */
    public function index()
    {
        return view('public.merch.index', [
            'items' => MerchItem::where('is_active', true)->latest()->get(),
            'paymentMethods' => PaymentMethod::active()
                ->with(['details' => fn ($q) => $q->where('is_active', true)])
                ->get(),
        ]);
    }

    /**
     * Place a merch order (LEDGER-FIRST)
     * JSON only
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'merch_item_id'     => ['required', 'exists:merch_items,id'],
            'buyer_name'        => ['required', 'string', 'max:255'],
            'quantity'          => ['required', 'integer', 'min:1'],
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'payment_detail_id' => ['nullable', 'exists:payment_details,id'],
            'reference'         => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok'     => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $item = MerchItem::where('id', $data['merch_item_id'])
            ->where('is_active', true)
            ->first();

        if (! $item) {
            return response()->json([
                'ok' => false,
                'error' => 'Selected merch item is unavailable.',
            ], 422);
        }

        $method = PaymentMethod::where('id', $data['payment_method_id'])
            ->where('is_active', true)
            ->first();

        if (! $method) {
            return response()->json([
                'ok' => false,
                'error' => 'Payment method is inactive.',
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

        return DB::transaction(function () use ($item, $method, $data) {

            $quantity = (int) $data['quantity'];
            $total    = bcmul($item->price, $quantity, 2);

            $tx = SupportTransaction::create([
                'user_id'           => Auth::id(),
                'support_type'      => 'merch',
                'amount'            => $total,
                'currency'          => $item->currency,
                'payment_method_id' => $method->id,
                'payment_detail_id' => $data['payment_detail_id'] ?? null,
                'reference'         => $data['reference'] ?? null,
                'status'            => 'pending',
            ]);

            $order = MerchOrder::create([
                'support_transaction_id' => $tx->id,
                'merch_item_id'          => $item->id,
                'user_id'                => Auth::id(),
                'quantity'               => $quantity,
                'delivery_meta'          => [
                    'buyer_name' => $data['buyer_name'],
                ],
            ]);

            return response()->json([
                'ok' => true,
                'message' => 'Merch order submitted successfully and is awaiting verification.',
                'order' => [
                    'id'     => $order->id,
                    'status' => $tx->status,
                ],
            ], 201);
        });
    }
}
