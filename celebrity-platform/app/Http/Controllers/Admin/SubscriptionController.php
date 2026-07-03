<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Services\EmailProducer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with([
                'user',
                'campaign',
                'supportTransaction.paymentMethod',
                'supportTransaction.paymentDetail',
                'supportTransaction.verifiedBy',
            ])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('interval')) {
            $query->where('interval', $request->interval);
        }

        if ($request->filled('ledger_status')) {
            $query->whereHas('supportTransaction', function ($q) use ($request) {
                $q->where('status', $request->ledger_status);
            });
        }

        return view('admin.subscriptions.index', [
            'subscriptions' => $query->get(),
        ]);
    }

    public function show(Subscription $subscription)
    {
        return view('admin.subscriptions.show', [
            'subscription' => $subscription->load([
                'user',
                'campaign',
                'supportTransaction.paymentMethod',
                'supportTransaction.paymentDetail',
                'supportTransaction.verifiedBy',
            ]),
        ]);
    }

    public function verify(Subscription $subscription)
{
    DB::transaction(function () use ($subscription) {

        // 1. Verify ledger (support transaction)
        $subscription->supportTransaction->update([
            'status'                => 'verified',
            'verified_by_admin_id'  => auth()->id(),
            'verified_at'           => now(),
        ]);

        // 2. Start subscription lifecycle IF not already started
        if (is_null($subscription->starts_at)) {

            $startsAt = now();

            // Calculate next charge based on interval
            $nextChargeAt = match ($subscription->interval) {
                'weekly'   => $startsAt->copy()->addWeek(),
                'monthly'  => $startsAt->copy()->addMonth(),
                'yearly'   => $startsAt->copy()->addYear(),
                default    => null,
            };

            $subscription->update([
                'starts_at'      => $startsAt,
                'next_charge_at' => $nextChargeAt,
                'status'         => $subscription->status === 'cancelled'
                                    ? 'cancelled'
                                    : 'active',
            ]);
        }
    });

    // 3. Notify subscriber
    if ($subscription->user) {
        EmailProducer::system([
            'to_email'  => $subscription->user->email,
            'to_name'   => $subscription->user->name,
            'subject'   => 'Subscription Verified',
            'body_html' => view('emails.system.subscription-verified', [
                'subscription' => $subscription,
            ])->render(),
        ]);
    }

    return back()->with('success', 'Subscription verified.');
}

    public function pause(Subscription $subscription)
    {
        $subscription->update([
            'status' => 'paused',
        ]);

        if ($subscription->user) {
            EmailProducer::system([
                'to_email'  => $subscription->user->email,
                'to_name'   => $subscription->user->name,
                'subject'   => 'Subscription Paused',
                'body_html' => view('emails.system.subscription-paused', [
                    'subscription' => $subscription,
                ])->render(),
            ]);
        }

        return back()->with('success', 'Subscription paused.');
    }

    public function resume(Subscription $subscription)
    {
        $subscription->update([
            'status' => 'active',
        ]);

        return back()->with('success', 'Subscription resumed.');
    }

    public function cancel(Subscription $subscription)
    {
        $subscription->update([
            'status'  => 'cancelled',
            'ends_at' => now(),
        ]);

        if ($subscription->user) {
            EmailProducer::system([
                'to_email'  => $subscription->user->email,
                'to_name'   => $subscription->user->name,
                'subject'   => 'Subscription Cancelled',
                'body_html' => view('emails.system.subscription-cancelled', [
                    'subscription' => $subscription,
                ])->render(),
            ]);
        }

        return back()->with('success', 'Subscription cancelled.');
    }
}
