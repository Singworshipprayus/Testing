<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentDetail;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentDetailController extends Controller
{
    /**
     * Admin payment details management page
     */
    public function index()
    {
        $methods = PaymentMethod::with(['details' => function ($q) {
            $q->latest();
        }])->latest()->get();

        return view('admin.payment-details.index', [
            'methods' => $methods,
        ]);
    }

    /**
     * Show edit form
     */
    public function edit(PaymentDetail $paymentDetail)
    {
        return view('admin.payment-details.edit', [
            'paymentDetail' => $paymentDetail,
        ]);
    }

    /**
     * Store a new payment detail
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'label'             => ['required', 'string', 'max:255'],
            'value'             => ['required', 'string', 'max:500'],
        ]);

        PaymentDetail::create([
            'payment_method_id' => $data['payment_method_id'],
            'label'             => $data['label'],
            'value'             => $data['value'],
            'is_active'         => true,
        ]);

        return back()->with('success', 'Payment detail added.');
    }

    /**
     * Update existing payment detail
     */
    public function update(Request $request, PaymentDetail $paymentDetail)
    {
        $data = $request->validate([
            'label'     => ['required', 'string', 'max:255'],
            'value'     => ['required', 'string', 'max:500'],
            'extra'     => ['nullable'],
            'is_active' => ['required', 'boolean'],
        ]);

        $paymentDetail->update([
            'label'     => $data['label'],
            'value'     => $data['value'],
            'extra'     => $data['extra'] ? json_decode($data['extra'], true) : null,
            'is_active' => $data['is_active'],
        ]);

        return back()->with('success', 'Payment detail updated.');
    }

    /**
     * Delete payment detail
     */
    public function destroy(PaymentDetail $paymentDetail)
    {
        $paymentDetail->delete();

        return back()->with('success', 'Payment detail deleted.');
    }
}
