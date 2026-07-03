<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTransaction;
use App\Services\EmailProducer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTransaction::with([
            'user',
            'paymentMethod',
            'paymentDetail',
            'verifiedBy',
            'donation.campaign',
            'gift.campaign',
            'merchOrder.merchItem',
            'subscription',
        ])->latest();

        if ($request->filled('support_type')) {
            $query->where('support_type', $request->support_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('admin.support-transactions.index', [
            'transactions' => $query->paginate(30),
        ]);
    }

    public function show(SupportTransaction $supportTransaction)
    {
        $supportTransaction->load([
            'user',
            'paymentMethod',
            'paymentDetail',
            'verifiedBy',
            'donation.campaign',
            'gift.campaign',
            'merchOrder.merchItem',
            'subscription',
        ]);

        return view('admin.support-transactions.show', [
            'transaction' => $supportTransaction,
        ]);
    }

    public function verify(SupportTransaction $supportTransaction)
    {
        if ($supportTransaction->status === SupportTransaction::STATUS_VERIFIED) {
            return back()->with('warning', 'Transaction already verified.');
        }

        DB::transaction(function () use ($supportTransaction) {

            $supportTransaction->update([
                'status'               => SupportTransaction::STATUS_VERIFIED,
                'verified_by_admin_id' => auth()->id(),
                'verified_at'          => now(),
            ]);

            $child = $supportTransaction->child();

            if ($child && $child->isFillable('status')) {
                $child->update([
                    'status'               => SupportTransaction::STATUS_VERIFIED,
                    'verified_by_admin_id' => auth()->id(),
                    'verified_at'          => now(),
                ]);
            }
        });

        $this->sendSystemEmail($supportTransaction, 'verified');

        return back()->with('success', 'Support transaction verified.');
    }

    public function reject(SupportTransaction $supportTransaction)
    {
        if ($supportTransaction->status === SupportTransaction::STATUS_REJECTED) {
            return back()->with('warning', 'Transaction already rejected.');
        }

        DB::transaction(function () use ($supportTransaction) {

            $supportTransaction->update([
                'status'               => SupportTransaction::STATUS_REJECTED,
                'verified_by_admin_id' => auth()->id(),
                'verified_at'          => now(),
            ]);

            $child = $supportTransaction->child();

            if ($child && $child->isFillable('status')) {
                $child->update([
                    'status'               => SupportTransaction::STATUS_REJECTED,
                    'verified_by_admin_id' => auth()->id(),
                    'verified_at'          => now(),
                ]);
            }
        });

        $this->sendSystemEmail($supportTransaction, 'rejected');

        return back()->with('success', 'Support transaction rejected.');
    }

    protected function sendSystemEmail(SupportTransaction $tx, string $action): void
    {
        if ($tx->support_type !== 'subscription') {
            return;
        }

        $user = $tx->user;

        if (! $user) {
            return;
        }

        $view = $action === 'verified'
            ? 'emails.system.subscription-verified'
            : 'emails.system.subscription-rejected';

        EmailProducer::system([
            'to_email' => $user->email,
            'to_name'  => $user->name,
            'subject'  => 'Subscription Update',
            'body_html'=> view($view, [
                'subscription' => $tx->subscription,
            ])->render(),
        ]);
    }
}
