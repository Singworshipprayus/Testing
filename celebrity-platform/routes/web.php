<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Api\DonationController as ApiDonationController;
use App\Http\Controllers\Api\GiftController as ApiGiftController;
use App\Http\Controllers\Api\SubscriptionController as ApiSubscriptionController;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\PaymentDetailController;
use App\Http\Controllers\Admin\DonationController;
use App\Http\Controllers\Admin\SupportTransactionController;
use App\Http\Controllers\Admin\GiftController as AdminGiftController;
use App\Http\Controllers\Admin\MerchController as AdminMerchController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\AdminBulkEmailController;
use App\Http\Controllers\Admin\CampaignImpactController;
use App\Http\Controllers\Admin\CampaignUpdateController;
use App\Http\Controllers\Admin\CampaignMediaController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Public Controllers (API / UI)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Public\DonationController as PublicDonationController;
use App\Http\Controllers\Public\GiftController;
use App\Http\Controllers\Public\SupportFeedController;
use App\Http\Controllers\Public\SubscriptionController;
use App\Http\Controllers\Public\MerchController;
use App\Http\Controllers\Public\CampaignController as PublicCampaignController;
use App\Http\Controllers\Public\RegistrationPendingController;

/*
|--------------------------------------------------------------------------
| Supporter Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Supporter\DashboardController;
use App\Http\Controllers\Supporter\SubscriptionController as SupporterSubscriptionController;
use App\Http\Controllers\Supporter\MerchController as SupporterMerchController;
use App\Http\Controllers\Supporter\SupportTransactionController as SupporterLedgerController;
use App\Http\Controllers\Supporter\SupportFeedController as SupporterSupportFeedController;
use App\Http\Controllers\Supporter\CampaignController as SupporterCampaignController;

/*
|--------------------------------------------------------------------------
| Public Landing
|--------------------------------------------------------------------------
*/
use App\Models\Campaign;
use App\Models\MerchItem;

Route::get('/', function () {
    return view('welcome', [
        'campaigns' => Campaign::query()
            ->where('is_active', true)
            ->latest()
            ->take(5)
            ->get(),

        'merchItems' => MerchItem::query()
            ->where('is_active', true)
            ->latest()
            ->take(5)
            ->get(),
    ]);
});

Route::get('/campaign/{campaign}', [PublicCampaignController::class, 'show'])
    ->name('campaign.show');

Route::get('/registration/pending', [RegistrationPendingController::class, 'show'])
    ->name('registration.pending');
/*
|--------------------------------------------------------------------------
| Support Hub (HUMAN ENTRY POINT)
|--------------------------------------------------------------------------
*/
Route::get('/support', function () {
    return view('support.index');
})->name('support.index');

/*
|--------------------------------------------------------------------------
| HUMAN SUPPORT PAGES (UI ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/donate', function () {
    return view('public.donation.index');
})->name('public.donation.index');

Route::get('/gift', function () {
    return view('public.gift.index');
})->name('public.gift.index');

Route::get('/subscription', [SubscriptionController::class, 'index'])
    ->name('subscription.index');

Route::get('/merch', [MerchController::class, 'index'])
    ->name('public.merch');

/*
|--------------------------------------------------------------------------
| SUPPORT APIs (JSON ONLY)
|--------------------------------------------------------------------------
*/
Route::prefix('api')->group(function () {

    /* Donations */
    Route::get('/donation/options', [ApiDonationController::class, 'options'])
        ->name('api.donation.options');

    Route::post('/donation', [ApiDonationController::class, 'store'])
        ->name('api.donation.store');

    /* Gifts */
    Route::post('/gift', [ApiGiftController::class, 'store'])
        ->name('api.gift.store');

    /* Subscriptions */
    Route::post('/subscription', [ApiSubscriptionController::class, 'store'])
        ->name('api.subscription.store');

    /* Merch (still public UI controller if not refactored yet) */
    Route::post('/merch/order', [MerchController::class, 'store'])
        ->name('api.merch.store');
});

/*
|--------------------------------------------------------------------------
| Public Support Feeds (READ-ONLY UI)
|--------------------------------------------------------------------------
*/
Route::get('/support/feed', [SupportFeedController::class, 'index'])
    ->name('support.feed');

Route::get('/support/campaign/{campaign}', [SupportFeedController::class, 'campaign'])
    ->name('support.feed.campaign');

Route::get('/support/gifts', [SupportFeedController::class, 'gifts'])
    ->name('support.feed.gifts');

/*
|--------------------------------------------------------------------------
| Authenticated Redirect
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return redirect()->to(
        auth()->user()->hasRole('admin') ? '/admin' : '/supporter'
    );
})->middleware(['auth'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA (SINGLE SOURCE OF TRUTH)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', fn () => view('admin.dashboard'))->name('dashboard');

/* Users */
Route::resource('users', UserController::class);
Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])
    ->name('users.toggle');

        /* Campaigns */
Route::resource('campaigns', CampaignController::class);

Route::patch('campaigns/{campaign}/toggle', [CampaignController::class, 'toggle'])
    ->name('campaigns.toggle');

        Route::post('campaigns/{campaign}/impacts', [CampaignImpactController::class, 'store'])
    ->name('campaign-impacts.store');

Route::patch('campaign-impacts/{impact}', [CampaignImpactController::class, 'update'])
    ->name('campaign-impacts.update');

Route::delete('campaign-impacts/{impact}', [CampaignImpactController::class, 'destroy'])
    ->name('campaign-impacts.destroy');

Route::post('campaigns/{campaign}/updates', [CampaignUpdateController::class, 'store'])
    ->name('campaign-updates.store');

Route::patch('campaign-updates/{update}', [CampaignUpdateController::class, 'update'])
    ->name('campaign-updates.update');

Route::delete('campaign-updates/{update}', [CampaignUpdateController::class, 'destroy'])
    ->name('campaign-updates.destroy');

Route::patch('campaign-updates/{update}/publish', [CampaignUpdateController::class, 'togglePublish'])
    ->name('campaign-updates.publish');

Route::post('campaigns/{campaign}/media', [CampaignMediaController::class, 'store'])
    ->name('campaign-media.store');

Route::patch('campaign-media/{media}', [CampaignMediaController::class, 'update'])
    ->name('campaign-media.update');

Route::delete('campaign-media/{media}', [CampaignMediaController::class, 'destroy'])
    ->name('campaign-media.destroy');

Route::patch('campaign-media/{media}/feature', [CampaignMediaController::class, 'toggleFeatured'])
    ->name('campaign-media.feature');

        /* Payments */
        Route::resource('payment-methods', PaymentMethodController::class);
        Route::resource('payment-details', PaymentDetailController::class);

        /* Donations */
Route::get('donations', [DonationController::class, 'index'])->name('donations.index');
Route::post('donations/{donation}/verify', [DonationController::class, 'verify'])->name('donations.verify');
Route::post('donations/{donation}/reject', [DonationController::class, 'reject'])->name('donations.reject');
Route::post('donations/{donation}/toggle-feed', [DonationController::class, 'toggleFeed'])
    ->name('donations.toggle-feed');

        /* Ledger */
        Route::get('support-transactions', [SupportTransactionController::class, 'index'])
            ->name('support-transactions.index');
        Route::get('support-transactions/{supportTransaction}', [SupportTransactionController::class, 'show'])
            ->name('support-transactions.show');
        Route::post('support-transactions/{supportTransaction}/verify', [SupportTransactionController::class, 'verify'])
            ->name('support-transactions.verify');
        Route::post('support-transactions/{supportTransaction}/reject', [SupportTransactionController::class, 'reject'])
            ->name('support-transactions.reject');

        /* Gifts */
        Route::get('gifts', [AdminGiftController::class, 'index'])->name('gifts.index');
        Route::get('gifts/{gift}', [AdminGiftController::class, 'show'])->name('gifts.show');
        Route::post('gifts/{gift}/verify', [AdminGiftController::class, 'verify'])->name('gifts.verify');
        Route::post('gifts/{gift}/reject', [AdminGiftController::class, 'reject'])->name('gifts.reject');
        Route::post('gifts/{gift}/toggle-visibility', [AdminGiftController::class, 'toggleVisibility'])
            ->name('gifts.toggle-visibility');

        /* Merch */
        Route::get('merch', [AdminMerchController::class, 'index'])->name('merch.index');
        Route::post('merch', [AdminMerchController::class, 'store'])->name('merch.store');
        Route::get('merch/{merchItem}/edit', [AdminMerchController::class, 'edit'])->name('merch.edit');
        Route::patch('merch/{merchItem}', [AdminMerchController::class, 'update'])->name('merch.update');
        Route::post('merch/{merchItem}/toggle', [AdminMerchController::class, 'toggle'])->name('merch.toggle');
        Route::get('merch-orders', [AdminMerchController::class, 'orders'])->name('merch.orders');
/* Merch Orders Actions */
Route::post('merch-orders/{order}/verify', [AdminMerchController::class, 'verifyOrder'])
    ->name('merch.orders.verify');

Route::post('merch-orders/{order}/reject', [AdminMerchController::class, 'rejectOrder'])
    ->name('merch.orders.reject');
        Route::delete('merch/{merchItem}', [AdminMerchController::class, 'destroy'])->name('merch.destroy');

        /* Subscriptions */
        Route::get('subscriptions', [AdminSubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::get('subscriptions/{subscription}', [AdminSubscriptionController::class, 'show'])->name('subscriptions.show');
        Route::post('subscriptions/{subscription}/verify', [AdminSubscriptionController::class, 'verify'])->name('subscriptions.verify');
        Route::post('subscriptions/{subscription}/pause', [AdminSubscriptionController::class, 'pause'])->name('subscriptions.pause');
        Route::post('subscriptions/{subscription}/resume', [AdminSubscriptionController::class, 'resume'])->name('subscriptions.resume');
        Route::post('subscriptions/{subscription}/cancel', [AdminSubscriptionController::class, 'cancel'])->name('subscriptions.cancel');

        /* Bulk Email */
        Route::get('emails', [AdminBulkEmailController::class, 'create'])->name('emails.compose');
        Route::post('emails', [AdminBulkEmailController::class, 'store'])->name('emails.send');
    });

Route::middleware(['auth', 'role:supporter'])
    ->prefix('supporter')
    ->name('supporter.')
    ->group(function () {

        /* Dashboard */
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        /* =========================
           SUPPORT PAGES (UI ONLY)
        ========================== */

Route::get('/campaign/{campaign}', [SupporterCampaignController::class, 'show'])
    ->name('campaign.show');

Route::get('/support/feed', [SupporterSupportFeedController::class, 'index'])
    ->name('support.feed');

Route::get('/support/campaign/{campaign}', [SupporterSupportFeedController::class, 'campaign'])
    ->name('support.campaign');

Route::get('/support/gifts', [SupporterSupportFeedController::class, 'gifts'])
    ->name('support.gifts');

        /* =========================
           SUPPORT ACTIONS (UI)
        ========================== */

        // Donations (static view, no controller data required)
        Route::get('/donate', function () {
            return view('supporter.donation.index');
        })->name('donation.index');

        // Gifts (static view, no controller data required)
        Route::get('/gift', function () {
            return view('supporter.gift.index');
        })->name('gift.index');

        // Subscription (REQUIRES data → controller)
        Route::get('/subscription', [\App\Http\Controllers\Supporter\SubscriptionController::class, 'index'])
            ->name('subscription.index');

        // Merch (REQUIRES data → controller)
        Route::get('/merch', [\App\Http\Controllers\Supporter\MerchController::class, 'index'])
            ->name('merch.index');

        /* =========================
           LEDGER
        ========================== */

        Route::get('/support-transactions', [SupporterLedgerController::class, 'index'])
    ->name('support-transactions.index');

Route::get('/updates', [DashboardController::class, 'updates'])
    ->name('updates.index');
});
require __DIR__.'/auth.php';
