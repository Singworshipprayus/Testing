<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\PaymentDetail;
use App\Models\PaymentMethod;
use App\Models\SupportTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{
    /**
     * Load campaigns + payment methods
     */
    public function options()
    {
        $campaigns = Campaign::active()
            ->with([
                'media' => fn ($q) => $q->orderBy('sort_order'),
                'impacts',
                'updates' => fn ($q) => $q->whereNotNull('published_at')->latest(),
            ])
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Campaign $c) {
                $goal = (float) ($c->goal_amount ?? 0);

                // ---- COMPUTE RAISED & PROGRESS (identical to admin logic) ----
                $raised = SupportTransaction::verified()
                    ->whereHas('donation', fn ($q) => $q->where('campaign_id', $c->id))
                    ->orWhereHas('gift', fn ($q) => $q->where('campaign_id', $c->id))
                    ->orWhereHas('subscription', fn ($q) => $q->where('campaign_id', $c->id))
                    ->sum('amount');

                $progress = $goal > 0
                    ? min(100, round(($raised / $goal) * 100))
                    : 0;
                // ----------------------------------------------------------------

                return [
                    'id' => $c->id,
                    'title' => $c->title,
                    'hero_tagline' => $c->hero_tagline,
                    'hero_media_type' => $c->hero_media_type,
                    'hero_image_url' => $c->hero_image_path
                        ? Storage::url($c->hero_image_path)
                        : null,
                    'hero_video_url' => $c->hero_video_url,

                    'summary' => $c->summary,
                    'description' => $c->description,
                    'problem_body' => $c->problem_body,
                    'celebrity_message' => $c->celebrity_message,
                    'celebrity_video_url' => $c->celebrity_video_url,

                    'goal_amount' => $c->goal_amount,
                    'currency' => $c->currency,

                    // ✅ Add computed values
                    'raised' => $raised,
                    'progress' => $progress,

                    'gallery' => $c->media->map(fn ($m) => [
                        'type' => $m->type,
                        'url' => $m->type === 'image'
                            ? Storage::url($m->path_or_url)
                            : $m->path_or_url,
                        'caption' => $m->caption,
                        'featured' => (bool) $m->is_featured,
                    ]),

                    'impacts' => $c->impacts->map(fn ($i) => [
                        'amount' => $i->amount,
                        'label' => $i->label,
                    ]),

                    'updates' => $c->updates->map(fn ($u) => [
                        'title' => $u->title,
                        'body' => $u->body,
                        'media_type' => $u->media_type,
                        'image_url' => $u->image_path ? Storage::url($u->image_path) : null,
                        'video_url' => $u->video_url,
                    ]),
                ];
            });

        $methods = PaymentMethod::active()
            ->with(['details' => function ($q) {
                $q->where('is_active', true)
                    ->orderByDesc('created_at');
            }])
            ->orderByDesc('created_at')
            ->get(['id', 'name', 'slug']);

        return response()->json([
            'ok'              => true,
            'campaigns'       => $campaigns,
            'payment_methods' => $methods,
        ]);
    }

    /**
     * Store donation (ledger-first)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'campaign_id'       => ['required', 'exists:campaigns,id'],
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'payment_detail_id' => ['required', 'exists:payment_details,id'],
            'donor_name'        => ['required', 'string', 'max:255'],
            'donor_email'       => ['nullable', 'email', 'max:255'],
            'amount'            => ['required', 'numeric', 'min:1'],
            'currency'          => ['required', 'string', 'max:10'],
            'reference'         => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok'     => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $campaign = Campaign::active()->findOrFail($data['campaign_id']);
        $method   = PaymentMethod::active()->findOrFail($data['payment_method_id']);
        $detail   = PaymentDetail::active()->findOrFail($data['payment_detail_id']);

        if ((int) $detail->payment_method_id !== (int) $method->id) {
            return response()->json([
                'ok'     => false,
                'errors' => ['payment_detail_id' => ['Invalid payment detail selected']],
            ], 422);
        }

        return DB::transaction(function () use ($data, $campaign, $method, $detail) {
            $ledger = SupportTransaction::create([
                'user_id'           => Auth::id(),
                'support_type'      => 'donation',
                'amount'            => $data['amount'],
                'currency'          => strtoupper($data['currency']),
                'payment_method_id' => $method->id,
                'payment_detail_id' => $detail->id,
                'reference'         => $data['reference'],
                'status'            => 'pending',
            ]);

            Donation::create([
                'support_transaction_id' => $ledger->id,
                'campaign_id'            => $campaign->id,
                'user_id'                => Auth::id(),
                'payment_method_id'      => $method->id,
                'payment_detail_id'      => $detail->id,
                'donor_name'             => $data['donor_name'],
                'donor_email'            => $data['donor_email'] ?? null,
                'amount'                 => $data['amount'],
                'currency'               => strtoupper($data['currency']),
                'reference'              => $data['reference'],
                'status'                 => 'pending',
            ]);

            return response()->json([
                'ok'      => true,
                'message' => 'Donation submitted and pending verification.',
            ], 201);
        });
    }
}
