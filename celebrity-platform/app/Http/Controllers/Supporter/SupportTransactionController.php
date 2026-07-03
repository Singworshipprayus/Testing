<?php

namespace App\Http\Controllers\Supporter;

use App\Http\Controllers\Controller;
use App\Models\SupportTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTransaction::with([
            'paymentMethod',
            'paymentDetail',
            'donation.campaign',
            'gift.campaign',
            'merchOrder.merchItem',
            'subscription',
        ])
        ->where('user_id', Auth::id())
        ->latest();

        if ($request->filled('support_type')) {
            $query->where('support_type', $request->support_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('supporter.support-transactions.index', [
            'transactions' => $query->get(),
        ]);
    }
}
