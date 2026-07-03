@extends('layouts.guest')

@section('title', 'Support a Campaign')

@php
    $theme = config('theme');
    $campaignId = request('campaign_id');
    $amountPrefill = request('amount');
@endphp

@section('content')

<div x-data="donationForm()" x-init="loadOptions(); initCooldown()">

<section class="relative overflow-hidden h-[45vh] md:h-[50vh] flex items-center">

    <!-- ===============================
         VIDEO HERO (CINEMATIC)
    =============================== -->
    <template x-if="selectedCampaign && selectedCampaign.hero_media_type === 'video' && selectedCampaign.hero_video_url">
        <div class="absolute inset-0 bg-black overflow-hidden">
            <video
    class="w-full h-full object-cover"
    autoplay
    muted
    loop
    playsinline
    preload="metadata"
    disableRemotePlayback
>
                <source :src="selectedCampaign.hero_video_url" type="video/mp4">
            </video>
        </div>
    </template>

    <!-- ===============================
         IMAGE HERO
    =============================== -->
    <template x-if="selectedCampaign && selectedCampaign.hero_media_type === 'image' && selectedCampaign.hero_image_url">
        <div class="absolute inset-0 bg-black">
            <img
                :src="selectedCampaign.hero_image_url"
                class="w-full h-full object-contain"
                alt=""
            >
        </div>
    </template>

    <!-- ===============================
         FALLBACK (NO SELECTION)
    =============================== -->
    <template x-if="!selectedCampaign">
        <div class="absolute inset-0 bg-slate-900"></div>
    </template>

    <!-- ===============================
         LIGHT READABILITY OVERLAYS
    =============================== -->
    <div class="absolute inset-0 bg-black/25"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-transparent to-black/30"></div>

    <!-- ===============================
         HERO CONTENT
    =============================== -->
    <div class="relative z-10 w-full">
        <div class="{{ $theme['layout']['container'] }} text-center space-y-4">

            <span class="{{ $theme['text']['eyebrow'] }} text-white/80">
                SUPPORT INITIATIVE
            </span>

            <h1 class="text-4xl md:text-5xl font-extrabold text-white"
                x-text="selectedCampaign ? selectedCampaign.title : 'Support a Campaign'">
            </h1>

            <template x-if="selectedCampaign && selectedCampaign.hero_tagline">
                <p class="max-w-2xl mx-auto text-white/90 text-lg leading-snug"
                   x-text="selectedCampaign.hero_tagline"></p>
            </template>

            <div class="{{ $theme['decorators']['accent_line'] }} mx-auto"></div>

        </div>
    </div>

</section>

{{-- ===============================
     STEP 0: CAMPAIGN PICKER (CARDS)
=============================== --}}
<section class="{{ $theme['layout']['section_padding'] }} py-8 md:py-10"
         x-show="!selectedCampaign"
         x-transition>

    <div class="{{ $theme['layout']['container'] }} space-y-6">

        <div class="text-center space-y-2">
            <h2 class="text-2xl md:text-3xl font-bold text-slate-900">
                Choose a Campaign to Support
            </h2>
            <p class="text-slate-600 text-sm md:text-base max-w-2xl mx-auto">
                Select a campaign below to view details and make a verified donation.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <template x-for="c in campaigns" :key="c.id">

                <div class="bg-white border rounded-2xl overflow-hidden shadow-sm flex flex-col">

                    {{-- Media --}}
                    <div class="relative h-48 bg-slate-200">
                        <template x-if="c.hero_media_type === 'image' && c.hero_image_url">
                            <img :src="c.hero_image_url"
                                 class="w-full h-full object-cover">
                        </template>

                        <template x-if="c.hero_media_type === 'video' && c.hero_video_url">
                            <video class="w-full h-full object-cover"
       autoplay muted loop playsinline
       disableRemotePlayback>
                                <source :src="c.hero_video_url" type="video/mp4">
                            </video>
                        </template>

                        <template x-if="!c.hero_image_url && !c.hero_video_url">
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">
                                No media available
                            </div>
                        </template>
                    </div>

                    {{-- Content --}}
                    <div class="p-4 flex-1 flex flex-col space-y-3">

                        <h3 class="font-semibold text-lg leading-tight text-slate-900"
                            x-text="c.title"></h3>

                        <p class="text-sm text-slate-600 line-clamp-3"
                           x-text="c.summary || 'Support this campaign and make a real impact.'"></p>

                        {{-- Progress --}}
                        <template x-if="c.goal_amount">
                            <div class="space-y-1 mt-2">
                                <div class="flex justify-between text-xs text-slate-500">
                                    <span x-text="`${c.raised} / ${c.goal_amount} ${c.currency}`"></span>
                                    <span class="font-semibold" x-text="`${c.progress}%`"></span>
                                </div>

                                <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                    <div class="h-2 rounded-full"
                                         :class="c.progress >= 100 ? 'bg-emerald-600' : 'bg-indigo-600'"
                                         :style="`width:${c.progress}%`">
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Actions --}}
                        <div class="mt-4 flex gap-3">

                            <button
                                @click="
                                    form.campaign_id = c.id;
                                    onCampaignChange();
                                "
                                class="flex-1 rounded-lg px-4 py-2 text-sm font-medium
                                       bg-indigo-600 text-white hover:bg-indigo-700 transition">
                                Donate
                            </button>

                            <button
                                @click="
                                    form.campaign_id = c.id;
                                    onCampaignChange();
                                    $nextTick(() => window.scrollTo({ top: 500, behavior: 'smooth' }));
                                "
                                class="flex-1 rounded-lg px-4 py-2 text-sm font-medium
                                       bg-slate-200 text-slate-800 hover:bg-slate-300 transition">
                                View
                            </button>

                        </div>

                    </div>

                </div>

            </template>

        </div>

    </div>
</section>

{{-- ===============================
     STEP 1: CAMPAIGN STORY
=============================== --}}
<template x-if="selectedCampaign">
    <section class="{{ $theme['layout']['section_padding'] }} py-8 md:py-10">
        <div class="{{ $theme['layout']['container'] }} max-w-4xl space-y-6">

            <template x-if="selectedCampaign.summary">
                <div class="space-y-2">
                    <h2 class="text-xl font-semibold text-slate-900">
                        Campaign Summary
                    </h2>
                    <p class="text-slate-700 leading-snug md:leading-normal"
                       x-text="selectedCampaign.summary"></p>
                </div>
            </template>

            <template x-if="selectedCampaign.problem_body">
                <div class="space-y-2">
                    <h2 class="text-xl font-semibold text-slate-900">
                        The Problem
                    </h2>
                    <p class="text-slate-700 leading-snug md:leading-normal"
                       x-text="selectedCampaign.problem_body"></p>
                </div>
            </template>

            <template x-if="selectedCampaign.description">
                <div class="space-y-2">
                    <h2 class="text-xl font-semibold text-slate-900">
                        About This Campaign
                    </h2>
                    <p class="text-slate-700 leading-snug md:leading-normal"
                       x-text="selectedCampaign.description"></p>
                </div>
            </template>

        </div>
    </section>
</template>

{{-- ===============================
     STEP 2: CELEBRITY MESSAGE
=============================== --}}
<template x-if="selectedCampaign && (selectedCampaign.celebrity_message || selectedCampaign.celebrity_video_url)">
    <section class="{{ $theme['layout']['section_padding'] }} py-8 md:py-10">
        <div class="{{ $theme['layout']['container'] }} max-w-4xl space-y-5">

            <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 text-center">
                A Message From Me
            </h2>

            <template x-if="selectedCampaign.celebrity_message">
                <p class="text-slate-700 leading-snug md:leading-normal text-center max-w-3xl mx-auto"
                   x-text="selectedCampaign.celebrity_message"></p>
            </template>

            <template x-if="selectedCampaign.celebrity_video_url">
                <div class="relative rounded-2xl overflow-hidden bg-black aspect-video max-w-4xl mx-auto">
                    <video
    class="w-full h-full object-cover"
    controls
    playsinline
    preload="metadata"
    disableRemotePlayback
>
                        <source :src="selectedCampaign.celebrity_video_url" type="video/mp4">
                    </video>
                </div>
            </template>

        </div>
    </section>
</template>

{{-- ===============================
     STEP 3: IMPACT BREAKDOWN
=============================== --}}
<template x-if="selectedCampaign && selectedCampaign.impacts && selectedCampaign.impacts.length">
    <section class="{{ $theme['layout']['section_padding'] }} bg-slate-50">
        <div class="{{ $theme['layout']['container'] }} max-w-5xl space-y-6">

            <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 text-center">
                Your Impact
            </h2>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="(impact, idx) in selectedCampaign.impacts" :key="idx">
                    <div class="rounded-2xl border bg-white p-5 text-center space-y-2">
                        <div class="text-3xl font-bold text-indigo-600"
                             x-text="selectedCampaign.currency + ' ' + impact.amount">
                        </div>

                        <p class="text-sm text-slate-600"
                           x-text="impact.label">
                        </p>
                    </div>
                </template>
            </div>

        </div>
    </section>
</template>

{{-- ===============================
     STEP 4: CAMPAIGN GALLERY
=============================== --}}
<template x-if="selectedCampaign && selectedCampaign.gallery && selectedCampaign.gallery.length">
    <section class="{{ $theme['layout']['section_padding'] }} py-8 md:py-10">
        <div class="{{ $theme['layout']['container'] }} max-w-6xl space-y-5">

            <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 text-center">
                Campaign Gallery
            </h2>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <template x-for="(item, idx) in selectedCampaign.gallery" :key="idx">

                    <!-- IMAGE -->
                    <template x-if="item.type === 'image'">
                        <figure class="rounded-2xl overflow-hidden border bg-white">
                            <img :src="item.url"
                                 class="w-full h-48 md:h-56 object-cover"
                                 loading="lazy">

                            <figcaption x-show="item.caption"
                                        class="p-3 text-xs text-slate-500"
                                        x-text="item.caption">
                            </figcaption>
                        </figure>
                    </template>

                    <!-- VIDEO (INLINE, NO HERO YET) -->
<figure
    x-show="item.type === 'video' || item.media_type === 'video'"
    x-cloak
    class="rounded-2xl overflow-hidden border bg-black"
>
    <video
    class="hero-video"
    autoplay
    muted
    loop
    playsinline
    preload="auto"
    disablepictureinpicture
    controlslist="nodownload noplaybackrate"
    disableRemotePlayback
>
    <source :src="selectedCampaign.hero_video_url" type="video/mp4">
</video>

    <figcaption
        x-show="item.caption"
        class="p-3 text-xs text-slate-400 bg-black/80"
        x-text="item.caption">
    </figcaption>
</figure>

                </template>

            </div>

        </div>
    </section>
</template>

{{-- ===============================
     STEP 5: CAMPAIGN UPDATES
=============================== --}}
<template x-if="selectedCampaign && selectedCampaign.updates && selectedCampaign.updates.length">
    <section class="{{ $theme['layout']['section_padding'] }} py-8 md:py-10">
        <div class="{{ $theme['layout']['container'] }} max-w-4xl space-y-6">

            <h2 class="text-xl md:text-2xl font-semibold tracking-tight text-slate-900 text-center">
                Campaign Updates
            </h2>

            <div class="space-y-4">

                <template x-for="(u, idx) in selectedCampaign.updates" :key="idx">
                    <article class="border rounded-2xl overflow-hidden bg-white">

                        <!-- UPDATE MEDIA -->
                        <template x-if="u.media_type === 'image' && u.image_url">
                            <img :src="u.image_url"
                                 class="w-full h-48 md:h-56 object-cover">
                        </template>

                        <template x-if="u.media_type === 'video' && u.video_url">
                            <video class="w-full h-48 md:h-56 object-cover"
       controls
       preload="metadata"
       playsinline
       disableRemotePlayback>
    <source :src="u.video_url" type="video/mp4">
</video>
                        </template>

                        <!-- UPDATE BODY -->
                        <div class="p-5 space-y-2">
                            <h3 class="text-base md:text-lg font-semibold leading-tight text-slate-900"
                                x-text="u.title">
                            </h3>

                            <p class="text-sm text-slate-600 leading-snug md:leading-normal"
                               x-text="u.body">
                            </p>
                        </div>

                    </article>
                </template>

            </div>

        </div>
    </section>
</template>


<section class="{{ $theme['layout']['section_padding'] }} py-8 md:py-10">
<div class="{{ $theme['layout']['container'] }} max-w-3xl space-y-8">

    <div class="{{ $theme['cards']['feature'] }} p-6 space-y-4 ring-1 ring-slate-200">

        <template x-if="errors.length">
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                <ul class="list-disc list-inside">
                    <template x-for="e in errors" :key="e"><li x-text="e"></li></template>
                </ul>
            </div>
        </template>

        <template x-if="submitted">
            <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-green-800 space-y-4">
                <p class="font-medium">✅ Donation submitted successfully.</p>
                <p class="text-sm">Your support is recorded and awaiting verification.</p>
                <button @click="resetForm"
                        class="{{ $theme['buttons']['secondary'] }} w-full">
                    Make Another Donation
                </button>
            </div>
        </template>

        <div x-show="!submitted" x-transition>

{{-- Change Campaign --}}
<template x-if="selectedCampaign">
    <div class="mb-4 text-center">
        <button
            @click="
                selectedCampaign = null;
                form.campaign_id = '';
                $nextTick(() => window.scrollTo({ top: 0, behavior: 'smooth' }));
            "
            class="inline-flex items-center gap-2
                   text-sm font-medium text-slate-600
                   hover:text-slate-900">

            ← Change Campaign
        </button>
    </div>
</template>

            <template x-if="selectedCampaign">
                <div class="border rounded-2xl overflow-hidden mb-6">

                    <template x-if="selectedCampaign.hero_image_url">
                        <img :src="selectedCampaign.hero_image_url"
                             class="w-full h-40 object-cover">
                    </template>

                    <div class="p-4 space-y-2 bg-slate-50">
                        <p class="text-base md:text-lg font-semibold leading-tight" x-text="selectedCampaign.title"></p>

                        <p class="text-sm text-slate-600"
                           x-text="selectedCampaign.summary || 'You are supporting this campaign.'"></p>

                        <template x-if="selectedCampaign.goal_amount">
    <div class="space-y-1">
        <div class="flex justify-between text-xs text-slate-500">
            <span
                x-text="`${selectedCampaign.raised} / ${selectedCampaign.goal_amount} ${selectedCampaign.currency}`">
            </span>
            <span class="font-semibold"
                  x-text="`${selectedCampaign.progress}%`">
            </span>
        </div>

        <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
            <div class="h-2 rounded-full transition-all"
                 :class="selectedCampaign.progress >= 100 ? 'bg-emerald-600' : 'bg-indigo-600'"
                 :style="`width:${selectedCampaign.progress}%`">
            </div>
        </div>
    </div>
</template>

                        <p class="text-xs text-slate-500 italic">You are about to make a direct impact.</p>
                    </div>

                </div>
            </template>

            {{-- Campaign Selector (hidden after selection) --}}
<div x-show="!selectedCampaign"
     x-transition
     class="mt-4">

    <select x-model="form.campaign_id"
            @change="onCampaignChange"
            class="w-full rounded-lg border px-3 py-2">
        <option value="">Select campaign</option>
        <template x-for="c in campaigns" :key="c.id">
            <option :value="c.id" x-text="c.title"></option>
        </template>
    </select>

</div>


            <input x-model="form.donor_name"
                   placeholder="Your name"
                   class="w-full rounded-lg border px-3 py-2 mt-4">

            <input type="number" min="1"
                   x-model.number="form.amount"
                   placeholder="Amount"
                   class="w-full rounded-lg border px-3 py-2 mt-4">

            <input x-model="form.currency" readonly
                   class="w-full rounded-lg border px-3 py-2 bg-slate-50 uppercase mt-4">

            <select x-model="form.payment_method_id" @change="onMethodChange"
                    class="w-full rounded-lg border px-3 py-2 mt-4">
                <option value="">Payment method</option>
                <template x-for="m in paymentMethods" :key="m.id">
                    <option :value="m.id" x-text="m.name"></option>
                </template>
            </select>

            <template x-if="paymentDetails.length">
    <select x-model="form.payment_detail_id"
            @change="onDetailChange"
            class="w-full rounded-lg border px-3 py-2 mt-4">
                    <option value="">Select payment detail</option>
                    <template x-for="d in paymentDetails" :key="d.id">
                        <option :value="d.id" x-text="d.label"></option>
                    </template>
                </select>
            </template>

            <template x-if="selectedDetail">
  <div class="border rounded-xl mt-4 bg-white shadow-sm overflow-hidden">

    <div class="px-4 py-3 bg-slate-50 border-b">
      <p class="text-sm font-semibold">Payment Instructions</p>
      <p class="text-xs text-slate-500">
        Carefully follow the details below to complete your donation correctly.
      </p>
    </div>

    <div class="px-4 py-4 space-y-4 text-sm text-slate-700">

      <!-- PAYMENT METHOD -->
      <div class="flex items-start gap-3">
        <div class="flex-1 min-w-0">
          <p class="font-medium">Payment Method</p>
          <p class="text-slate-600 break-all" x-text="selectedMethodName"></p>
        </div>
        <button type="button"
                @click="
    form.campaign_id = c.id;
    onCampaignChange();
    $nextTick(() => window.scrollTo({ top: 900, behavior: 'smooth' }));
">
          Copy
        </button>
      </div>

      <!-- PAYMENT DETAIL -->
      <div class="flex items-start gap-3">
        <div class="flex-1 min-w-0">
          <p class="font-medium">Payment Detail</p>
          <p class="text-slate-600 break-all" x-text="selectedDetail.label"></p>
        </div>
        <button type="button"
                @click="copyText(selectedDetail.label)"
                class="shrink-0 whitespace-nowrap text-xs px-2 py-1 rounded bg-slate-200 hover:bg-slate-300">
          Copy
        </button>
      </div>

      <!-- TRANSFER INSTRUCTIONS -->
      <div>
        <p class="font-medium">Transfer Instructions</p>
        <p class="whitespace-pre-line text-slate-600"
           x-text="selectedDetail.instructions"></p>
      </div>

      <p class="text-xs text-slate-500">
        After completing the transfer exactly as shown above,
        enter the payment reference and submit this form for verification.
      </p>

    </div>
  </div>
</template>

            <input x-model="form.reference"
                   placeholder="Transaction / Payment Reference"
                   class="w-full rounded-lg border px-3 py-2 mt-4">

<label class="flex items-start gap-2 text-sm mt-4">
    <input type="checkbox"
           x-model="confirmed"
           class="mt-1 rounded border-slate-300">
    <span>
        I confirm that I have completed this payment exactly as instructed.
    </span>
</label>

            <button @click="submit"
                    :disabled="loading || !confirmed || cooldownActive"
                    class="w-full {{ $theme['buttons']['primary'] }} mt-6 py-3 text-base font-semibold disabled:opacity-60">
                <span x-show="!loading">Submit Donation</span>
                <span x-show="loading">Submitting…</span>
            </button>
<template x-if="cooldownActive && !submitted">
    <p class="text-xs text-slate-500 text-center mt-2">
        Please wait <span class="font-semibold" x-text="cooldownText"></span>
        before making another donation.
    </p>
</template>

        </div>
    </div>
</div>
</section>
</div>
<script>
function donationForm() {
    return {
        campaigns: [],
        paymentMethods: [],
        paymentDetails: [],
        selectedCampaign: null,
        selectedDetail: null,
        errors: [],
        loading: false,
        submitted: false,
confirmed: false,
showGuide: false,
selectedMethodName: '',

cooldownUntil: null,
cooldownActive: false,
cooldownText: '',

        form: {
            campaign_id: '{{ $campaignId }}',
            donor_name: '',
            amount: '{{ $amountPrefill }}',
            currency: '',
            payment_method_id: '',
            payment_detail_id: '',
            reference: '',
        },

        async loadOptions() {
            const r = await fetch('{{ route('api.donation.options') }}');
            const d = await r.json();

            this.campaigns = d.campaigns || [];
            this.paymentMethods = d.payment_methods || [];

            if (this.form.campaign_id) {
                this.onCampaignChange();
            }
        },
copyText(text) {
    if (!text) return;
    navigator.clipboard.writeText(text);
},

initCooldown() {
    const t = localStorage.getItem('donation_cooldown_until');
    if (t && Date.now() < t) {
        this.cooldownUntil = parseInt(t);
        this.cooldownActive = true;
        this.startCooldownTick();
    }
},

startCooldown() {
    this.cooldownUntil = Date.now() + (5 * 60 * 1000);
    localStorage.setItem('donation_cooldown_until', this.cooldownUntil);
    this.cooldownActive = true;
    this.startCooldownTick();
},

startCooldownTick() {
    const tick = () => {
        if (!this.cooldownActive) return;

        const diff = this.cooldownUntil - Date.now();
        if (diff <= 0) {
            this.cooldownActive = false;
            this.cooldownText = '';
            localStorage.removeItem('donation_cooldown_until');
            return;
        }

        const m = Math.floor(diff / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        this.cooldownText = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
        setTimeout(tick, 1000);
    };
    tick();
},
        onCampaignChange() {
            this.selectedCampaign = this.campaigns.find(c => c.id == this.form.campaign_id);
            if (!this.selectedCampaign) return;

            this.form.currency = this.selectedCampaign.currency || '';

            this.$nextTick(() => {
                window.scrollTo({ top: 320, behavior: 'smooth' });
            });
        },

        onMethodChange() {
    const method = this.paymentMethods.find(
        m => m.id == this.form.payment_method_id
    );

    this.paymentDetails = method ? (method.details || []) : [];
    this.selectedMethodName = method ? method.name : '';
    this.form.payment_detail_id = '';
    this.selectedDetail = null;
},

onDetailChange() {
    this.selectedDetail = this.paymentDetails.find(
        d => d.id == this.form.payment_detail_id
    ) || null;

    this.showGuide = false;
},

        submit() {
            if (this.loading || this.submitted) return;

            this.loading = true;
            this.errors = [];

            fetch('{{ route('api.donation.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(this.form)
            })
            .then(r => r.json())
            .then(d => {
                this.loading = false;

                if (!d.ok) {
                    this.errors = Object.values(d.errors || {}).flat();
                    return;
                }

                this.startCooldown();
this.submitted = true;
            })
            .catch(() => {
                this.loading = false;
                this.errors = ['Submission failed. Please try again.'];
            });
        },

        resetForm() {
    this.submitted = false;
    this.errors = [];
    this.confirmed = false;
    this.showGuide = false;
this.selectedMethodName = '';

    this.form = {
        campaign_id: '',
        donor_name: '',
        amount: '',
        currency: '',
        payment_method_id: '',
        payment_detail_id: '',
        reference: '',
    };

    this.selectedCampaign = null;
    this.selectedDetail = null;
    this.paymentDetails = [];
}
    }
}
</script>

@endsection
