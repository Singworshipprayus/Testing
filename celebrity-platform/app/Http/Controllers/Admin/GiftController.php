<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gift;
use App\Services\EmailProducer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GiftController extends Controller
{
    public function index(Request $request)
    {
        $query = Gift::with([
            'campaign',
            'supportTransaction.user',
            'supportTransaction.paymentMethod',
            'supportTransaction.paymentDetail',
            'supportTransaction.verifiedBy',
        ])->latest();

        if ($request->filled('visibility')) {
            $query->where('visibility', $request->visibility);
        }

        if ($request->filled('campaign_id')) {
            $query->where('campaign_id', $request->campaign_id);
        }

        if ($request->filled('status')) {
            $query->whereHas('supportTransaction', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        return view('admin.gifts.index', [
            'gifts' => $query->get(),
        ]);
    }

    public function show(Gift $gift)
    {
        return view('admin.gifts.show', [
            'gift' => $gift->load([
                'campaign',
                'supportTransaction.user',
                'supportTransaction.paymentMethod',
                'supportTransaction.paymentDetail',
                'supportTransaction.verifiedBy',
            ]),
        ]);
    }

    public function toggleVisibility(Gift $gift)
    {
        $gift->update([
            'visibility' => $gift->visibility === 'public' ? 'private' : 'public',
        ]);

        return back()->with('success', 'Gift visibility updated.');
    }

    public function verify(Gift $gift)
    {
        DB::transaction(function () use ($gift) {
            if (! $gift->supportTransaction) {
                abort(422, 'Ledger record missing.');
            }

            $gift->supportTransaction->update([
                'status'               => 'verified',
                'verified_by_admin_id' => auth()->id(),
                'verified_at'          => now(),
            ]);
        });

        $user = $gift->supportTransaction?->user;

        if ($user) {
            EmailProducer::system([
                'to_email' => $user->email,
                'to_name'  => $user->name,
                'subject'  => 'Your gift has been approved',
                'body_html'=> view('emails.system.gift-verified', [
                    'gift' => $gift,
                ])->render(),
            ]);
        }

        return back()->with('success', 'Gift verified successfully.');
    }

    public function reject(Gift $gift)
    {
        DB::transaction(function () use ($gift) {
            if (! $gift->supportTransaction) {
                abort(422, 'Ledger record missing.');
            }

            $gift->supportTransaction->update([
                'status'               => 'rejected',
                'verified_by_admin_id' => auth()->id(),
                'verified_at'          => now(),
            ]);
        });

        $user = $gift->supportTransaction?->user;

        if ($user) {
            EmailProducer::system([
                'to_email' => $user->email,
                'to_name'  => $user->name,
                'subject'  => 'Your gift was not approved',
                'body_html'=> view('emails.system.gift-rejected', [
                    'gift' => $gift,
                ])->render(),
            ]);
        }

        return back()->with('success', 'Gift rejected.');
    }
}
