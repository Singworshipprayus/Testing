@extends('layouts.supporter')

@section('title', 'Subscription Support')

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
                RECURRING SUPPORT
            </span>

            <h1 class="text-4xl md:text-5xl font-extrabold text-white">
                Start a Subscription
            </h1>

            <p class="max-w-2xl mx-auto text-lg text-white/90">
                Subscriptions become active only after admin verification.
            </p>

            <div class="{{ $theme['decorators']['accent_line'] }} mx-auto"></div>

        </div>
    </div>

</section>

{{-- =====================================================
    MAIN CONTENT (UNCHANGED)
====================================================== --}}
<section class="{{ $theme['layout']['section_padding'] }}">
<div class="{{ $theme['layout']['container'] }} space-y-16"
     x-data="subscriptionForm()"
x-init="initCooldown()">

    <div class="{{ $theme['cards']['interactive'] }} p-8 max-w-2xl mx-auto space-y-6">

        <template x-if="errors.length">
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    <template x-for="err in errors" :key="err">
                        <li x-text="err"></li>
                    </template>
                </ul>
            </div>
        </template>

        <template x-if="success">
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-5 text-emerald-800 space-y-3">
                <p class="font-medium">✅ Subscription submitted successfully</p>
                <p class="text-sm">Your subscription will activate after admin verification.</p>

                <button @click="reset"
                        class="{{ $theme['buttons']['secondary'] }} w-full">
                    Start Another Subscription
                </button>
            </div>
        </template>

        <div x-show="!success" x-transition class="space-y-6">

            <div>
                <label class="{{ $theme['text']['caption'] }}">Your Name</label>
                <input type="text"
                       x-model="form.subscriber_name"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div>
                <label class="{{ $theme['text']['caption'] }}">Campaign (optional)</label>
                <select x-model="form.campaign_id"
                        class="w-full border rounded-lg px-3 py-2">
                    <option value="">No campaign</option>
                    @foreach($campaigns as $c)
                        <option value="{{ $c->id }}">{{ $c->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="{{ $theme['text']['caption'] }}">Amount (USD)</label>
                    <input type="number"
                           min="1"
                           x-model.number="form.amount"
                           class="w-full border rounded-lg px-3 py-2">
                </div>

                <div>
                    <label class="{{ $theme['text']['caption'] }}">Interval</label>
                    <select x-model="form.interval"
                            class="w-full border rounded-lg px-3 py-2">
                        <option value="monthly">Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>

            <input type="hidden" x-model="form.currency" value="USD">

            <div>
                <label class="{{ $theme['text']['caption'] }}">Payment Method</label>
                <select x-model="form.payment_method_id"
                        @change="onMethodChange"
                        class="w-full border rounded-lg px-3 py-2">
                    <option value="">Select method</option>
                    @foreach($paymentMethods as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>

            <template x-if="paymentDetails.length">
                <div>
                    <label class="{{ $theme['text']['caption'] }}">Payment Detail</label>
                    <select x-model="form.payment_detail_id"
        @change="onDetailChange"
        class="w-full border rounded-lg px-3 py-2">
                        <option value="">Select detail</option>
                        <template x-for="d in paymentDetails" :key="d.id">
                            <option :value="d.id" x-text="d.label"></option>
                        </template>
                    </select>
                </div>
            </template>

<template x-if="selectedDetail">
  <div class="border rounded-xl bg-white shadow-sm overflow-hidden">

    <div class="px-4 py-3 bg-slate-50 border-b">
      <p class="text-sm font-semibold">Payment Instructions</p>
      <p class="text-xs text-slate-500">
        Carefully follow the details below to complete your subscription correctly.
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
            <div>
                <label class="{{ $theme['text']['caption'] }}">Reference (optional)</label>
                <input type="text"
                       x-model="form.reference"
                       class="w-full border rounded-lg px-3 py-2">
            </div>

<label class="flex items-start gap-2 text-sm">
    <input type="checkbox"
           x-model="confirmed"
           class="mt-1 rounded border-slate-300">
    <span>
        I confirm that I have completed this payment exactly as instructed.
    </span>
</label>
            <button @click="submit"
        :disabled="loading || !confirmed || cooldownActive"
        class="{{ $theme['buttons']['primary'] }} w-full disabled:opacity-60">
                <span x-show="!loading">Start Subscription</span>
                <span x-show="loading">Submitting…</span>
            </button>
<template x-if="cooldownActive && !success">
    <p class="text-xs text-slate-500 text-center mt-2">
        Please wait <span class="font-semibold" x-text="cooldownText"></span>
        before starting another subscription.
    </p>
</template>
        </div>
    </div>
</div>
</section>

<script>
function subscriptionForm() {
    return {
        errors: [],
        success: false,
        loading: false,
        paymentDetails: [],
confirmed: false,
showGuide: false,
selectedDetail: null,
selectedMethodName: '',

cooldownUntil: null,
cooldownActive: false,
cooldownText: '',

        form: {
            subscriber_name: '',
            campaign_id: '',
            amount: '',
            currency: 'USD',
            interval: 'monthly',
            payment_method_id: '',
            payment_detail_id: '',
            reference: '',
        },
copyText(text) {
    if (!text) return;
    navigator.clipboard.writeText(text);
},
        onMethodChange() {
    const method = @json($paymentMethods)
        .find(m => m.id == this.form.payment_method_id);

    this.paymentDetails = method ? (method.details || []) : [];
    this.selectedMethodName = method ? method.name : '';
    this.form.payment_detail_id = '';
    this.selectedDetail = null;
    this.showGuide = false;
},
onDetailChange() {
    this.selectedDetail = this.paymentDetails.find(
        d => d.id == this.form.payment_detail_id
    ) || null;
    this.showGuide = false;
},

initCooldown() {
    const t = localStorage.getItem('subscription_cooldown_until');
    if (t && Date.now() < t) {
        this.cooldownUntil = parseInt(t);
        this.cooldownActive = true;
        this.startCooldownTick();
    }
},

startCooldown() {
    this.cooldownUntil = Date.now() + (5 * 60 * 1000);
    localStorage.setItem('subscription_cooldown_until', this.cooldownUntil);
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
            localStorage.removeItem('subscription_cooldown_until');
            return;
        }

        const m = Math.floor(diff / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        this.cooldownText = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
        setTimeout(tick, 1000);
    };
    tick();
},

        async submit() {
            if (this.loading) return;

            this.loading = true;
            this.errors = [];

            const res = await fetch('{{ route('api.subscription.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(this.form)
            });

            const data = await res.json();
            this.loading = false;

            if (!data.ok) {
                this.errors = Object.values(data.errors || { error: [data.error] }).flat();
                return;
            }
this.startCooldown();
            this.success = true;
        },

        reset() {
    this.success = false;
    this.errors = [];
    this.confirmed = false;
    this.showGuide = false;
    this.selectedDetail = null;
this.selectedMethodName = '';

    this.form = {
        subscriber_name: '',
        campaign_id: '',
        amount: '',
        currency: 'USD',
        interval: 'monthly',
        payment_method_id: '',
        payment_detail_id: '',
        reference: '',
    };

    this.paymentDetails = [];
}
    }
}
</script>
@endsection
