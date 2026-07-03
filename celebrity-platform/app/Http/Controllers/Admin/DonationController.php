<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Services\EmailProducer;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with([
                'campaign',
                'paymentMethod',
                'paymentDetail',
                'supportTransaction',
                'user',
            ])
            ->latest()
            ->paginate(25);

        return view('admin.donations.index', compact('donations'));
    }

    public function verify(Donation $donation)
    {
        DB::transaction(function () use ($donation) {

            // 🔒 HARD GUARDS (PERMANENT)
            if (! $donation->campaign_id) {
                abort(500, 'Donation has no campaign linked.');
            }

            if (! $donation->supportTransaction) {
                abort(500, 'Donation has no support transaction.');
            }

            // 🔁 FORCE CAMPAIGN LINK ON TRANSACTION
            $donation->supportTransaction->update([
                'campaign_id'          => $donation->campaign_id,
                'support_type'         => 'donation',
                'status'               => 'verified',
                'verified_by_admin_id' => auth()->id(),
                'verified_at'          => now(),
            ]);

            $donation->update([
                'status'               => 'verified',
                'verified_by_admin_id' => auth()->id(),
                'verified_at'          => now(),
            ]);
        });

        if ($donation->donor_email) {
            EmailProducer::system([
                'to_email' => $donation->donor_email,
                'to_name'  => $donation->donor_name,
                'subject'  => 'Donation Verified',
                'body_html'=> view('emails.system.donation-verified', [
                    'donation' => $donation,
                ])->render(),
            ]);
        }

        return back()->with('success', 'Donation verified successfully.');
    }

    public function reject(Donation $donation)
    {
        DB::transaction(function () use ($donation) {

            if ($donation->supportTransaction) {
                $donation->supportTransaction->update([
                    'status'               => 'rejected',
                    'verified_by_admin_id' => auth()->id(),
                    'verified_at'          => now(),
                ]);
            }

            $donation->update([
                'status'               => 'rejected',
                'verified_by_admin_id' => auth()->id(),
                'verified_at'          => now(),
            ]);
        });

        if ($donation->donor_email) {
            EmailProducer::system([
                'to_email' => $donation->donor_email,
                'to_name'  => $donation->donor_name,
                'subject'  => 'Donation Update',
                'body_html'=> view('emails.system.donation-rejected', [
                    'donation' => $donation,
                ])->render(),
            ]);
        }

        return back()->with('success', 'Donation rejected.');
    }

    public function toggleFeed(Donation $donation)
    {
        if ($donation->status !== 'verified') {
            return back()->with('error', 'Only verified donations can be shown on the public feed.');
        }

        $donation->update([
            'show_on_feed' => ! $donation->show_on_feed,
        ]);

        return back()->with(
            'success',
            $donation->show_on_feed
                ? 'Donation is now visible on the public feed.'
                : 'Donation has been hidden from the public feed.'
        );
    }
}
