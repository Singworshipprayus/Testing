@extends('layouts.supporter')

@section('title', 'Send a Gift')

@php
    $theme    = config('theme');
    $content  = config('celebrity_content');

    function load_images($path) {
        $dir = public_path($path);
        if (!is_dir($dir)) return [];

        return collect(scandir($dir))
            ->reject(fn ($f) => in_array($f, ['.', '..']))
            ->map(fn ($f) => asset($path.'/'.$f))
            ->values()
            ->toArray();
    }

    $heroImages = load_images($content['hero']['images_path']);
@endphp

@section('content')

{{-- =====================================================
    HERO — CONSISTENT, READABLE, CONTROLLED HEIGHT (LOCKED)
====================================================== --}}
<section class="relative overflow-hidden h-[45vh] md:h-[50vh] flex items-center">

    {{-- Background Image --}}
    @if(count($heroImages))
        <div class="absolute inset-0">
            <img
                src="{{ $heroImages[0] }}"
                class="w-full h-full object-cover">
        </div>
    @endif

    {{-- Dark base (structure) --}}
    <div class="absolute inset-0 bg-black/60"></div>

    {{-- Gradient (visual control) --}}
    <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/20 to-black/65"></div>

    {{-- Content --}}
    <div class="relative z-10 w-full">
        <div class="{{ $theme['layout']['container'] }} text-center space-y-6">

            <span class="{{ $theme['text']['eyebrow'] }} text-white/80">
                SUPPORT EXPRESSION
            </span>

            <h1 class="text-4xl md:text-5xl font-extrabold text-white">
                Send a Gift
            </h1>

            <div class="{{ $theme['decorators']['accent_line'] }} mx-auto"></div>

        </div>
    </div>

</section>

{{-- =====================================================
    MAIN CONTENT (UNCHANGED)
====================================================== --}}
<section class="{{ $theme['layout']['section_padding'] }}">
<div class="{{ $theme['layout']['container'] }} max-w-3xl space-y-16"
     x-data="giftForm()"
     x-init="loadOptions(); initCooldown()">

    <div class="{{ $theme['cards']['feature'] }} p-8 space-y-6">

        <!-- Errors -->
        <template x-if="errors.length">
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    <template x-for="e in errors" :key="e">
                        <li x-text="e"></li>
                    </template>
                </ul>
            </div>
        </template>

        <!-- Success -->
        <template x-if="submitted">
            <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-green-800 space-y-4">
                <p class="font-medium">🎁 Gift submitted successfully.</p>
                <p class="text-sm">Your gift is awaiting verification.</p>

                <button @click="resetForm"
                        class="{{ $theme['buttons']['secondary'] }} w-full">
                    Send Another Gift
                </button>
            </div>
        </template>

        <div x-show="!submitted" x-transition>

            <!-- Campaign -->
            <select x-model="form.campaign_id"
                    class="w-full rounded-lg border px-3 py-2">
                <option value="">No campaign</option>
                <template x-for="c in campaigns" :key="c.id">
                    <option :value="c.id" x-text="c.title"></option>
                </template>
            </select>

            <!-- Donor Name -->
            <input x-model="form.donor_name"
                   placeholder="Your name"
                   class="w-full rounded-lg border px-3 py-2 mt-4">

            <!-- Emoji -->
            <input x-model="form.emoji"
                   placeholder="Emoji (optional, e.g. 🎁 ❤️)"
                   class="w-full rounded-lg border px-3 py-2 mt-4">

            <!-- Message -->
            <textarea x-model="form.message"
                      rows="4"
                      placeholder="Your message (optional)"
                      class="w-full rounded-lg border px-3 py-2 mt-4"></textarea>

            <!-- Amount -->
            <input type="number" min="1"
                   x-model.number="form.amount"
                   placeholder="Amount (USD)"
                   class="w-full rounded-lg border px-3 py-2 mt-4">

            <!-- Payment Method -->
            <select x-model="form.payment_method_id"
                    @change="onMethodChange"
                    class="w-full rounded-lg border px-3 py-2 mt-4">
                <option value="">Payment method</option>
                <template x-for="m in paymentMethods" :key="m.id">
                    <option :value="m.id" x-text="m.name"></option>
                </template>
            </select>

            <!-- Payment Detail -->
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
        Carefully follow the details below to complete your gift correctly.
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
                @click="copyText(selectedMethodName)"
                class="shrink-0 whitespace-nowrap text-xs px-2 py-1 rounded bg-slate-200 hover:bg-slate-300">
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

            <!-- Reference -->
            <input x-model="form.reference"
                   placeholder="Transaction / Payment Reference"
                   class="w-full rounded-lg border px-3 py-2 mt-4">

            <!-- Visibility -->
            <select x-model="form.visibility"
                    class="w-full rounded-lg border px-3 py-2 mt-4">
                <option value="public">Public (show on community feed)</option>
                <option value="private">Private</option>
            </select>

<label class="flex items-start gap-2 text-sm mt-4">
    <input type="checkbox"
           x-model="confirmed"
           class="mt-1 rounded border-slate-300">
    <span>
        I confirm that I have completed this payment exactly as instructed.
    </span>
</label>

            <!-- Submit -->
            <button @click="submit"
        :disabled="loading || !confirmed || cooldownActive"
        class="w-full {{ $theme['buttons']['primary'] }} mt-6 disabled:opacity-60">
                <span x-show="!loading">Send Gift</span>
                <span x-show="loading">Submitting…</span>
            </button>
<template x-if="cooldownActive && !submitted">
    <p class="text-xs text-slate-500 text-center mt-2">
        Please wait <span class="font-semibold" x-text="cooldownText"></span>
        before sending another gift.
    </p>
</template>
        </div>
    </div>
</div>
</section>

<script>
function giftForm() {
    return {
        campaigns: [],
        paymentMethods: [],
        paymentDetails: [],
        submitted: false,
        loading: false,
confirmed: false,
selectedMethodName: '',

cooldownUntil: null,
cooldownActive: false,
cooldownText: '',
selectedDetail: null,
        errors: [],

        form: {
            campaign_id: '',
            donor_name: '',
            emoji: '',
            message: '',
            amount: '',
            payment_method_id: '',
            payment_detail_id: '',
            reference: '',
            visibility: 'public',
        },
copyText(text) {
    if (!text) return;
    navigator.clipboard.writeText(text);
},
        async loadOptions() {
            const r = await fetch('{{ route('api.donation.options') }}');
            const d = await r.json();
            this.campaigns = d.campaigns || [];
            this.paymentMethods = d.payment_methods || [];
        },

initCooldown() {
    const t = localStorage.getItem('gift_cooldown_until');
    if (t && Date.now() < t) {
        this.cooldownUntil = parseInt(t);
        this.cooldownActive = true;
        this.startCooldownTick();
    }
},

startCooldown() {
    this.cooldownUntil = Date.now() + (5 * 60 * 1000);
    localStorage.setItem('gift_cooldown_until', this.cooldownUntil);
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
            localStorage.removeItem('gift_cooldown_until');
            return;
        }

        const m = Math.floor(diff / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        this.cooldownText = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
        setTimeout(tick, 1000);
    };
    tick();
},

        onMethodChange() {
    const m = this.paymentMethods.find(
        x => x.id == this.form.payment_method_id
    );

    this.paymentDetails = m ? (m.details || []) : [];
    this.selectedMethodName = m ? m.name : '';
    this.form.payment_detail_id = '';
    this.selectedDetail = null;
},

onDetailChange() {
    this.selectedDetail = this.paymentDetails.find(
        d => d.id == this.form.payment_detail_id
    ) || null;
},

        submit() {
            if (this.loading) return;

            this.loading = true;
            this.errors = [];

            fetch('{{ route('api.gift.store') }}', {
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
this.confirmed = false;
this.selectedMethodName = '';
this.selectedDetail = null;
            this.errors = [];
            this.form = {
                campaign_id: '',
                donor_name: '',
                emoji: '',
                message: '',
                amount: '',
                payment_method_id: '',
                payment_detail_id: '',
                reference: '',
                visibility: 'public',
            };
            this.paymentDetails = [];
        }
    }
}
</script>
@endsection
