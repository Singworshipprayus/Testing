@extends('layouts.supporter')

@section('title', 'Official Merch')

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

    @if(count($heroImages))
        <div class="absolute inset-0">
            <img src="{{ $heroImages[0] }}" class="w-full h-full object-cover">
        </div>
    @endif

    <div class="absolute inset-0 bg-black/60"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/20 to-black/65"></div>

    <div class="relative z-10 w-full">
        <div class="{{ $theme['layout']['container'] }} text-center space-y-6">
            <span class="{{ $theme['text']['eyebrow'] }} text-white/80">
                OFFICIAL SUPPORT
            </span>

            <h1 class="text-4xl md:text-5xl font-extrabold text-white">
                Official Merchandise
            </h1>

            <p class="max-w-2xl mx-auto text-lg text-white/90">
                Verified merchandise purchases directly supporting this platform.
            </p>

            <div class="{{ $theme['decorators']['accent_line'] }} mx-auto"></div>
        </div>
    </div>
</section>

{{-- =====================================================
    MAIN CONTENT
====================================================== --}}
<section class="{{ $theme['layout']['section_padding'] }}">
<div class="{{ $theme['layout']['container'] }} space-y-16"
     x-data="merchStore()"
     x-init="initCooldown()">

    {{-- MERCH GRID --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($items as $item)
            <div class="{{ $theme['cards']['feature'] }} overflow-hidden flex flex-col">

                {{-- IMAGE --}}
                <div class="aspect-square bg-slate-100 overflow-hidden">
                    @if($item->image_url)
                        <img src="{{ $item->image_url }}"
                             alt="{{ $item->title }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-xs text-slate-400">
                            No image available
                        </div>
                    @endif
                </div>

                {{-- CONTENT --}}
                <div class="p-6 flex flex-col flex-1">

                    <div class="space-y-2 flex-1">
                        <h3 class="{{ $theme['text']['heading_secondary'] }}">
                            {{ $item->title }}
                        </h3>

                        <p class="{{ $theme['text']['body_secondary'] }}">
                            {{ $item->description ?? 'Official limited merchandise item.' }}
                        </p>
                    </div>

                    <div class="mt-6 space-y-1">
                        <p class="{{ $theme['text']['heading_primary'] }}">
                            {{ $item->currency }} {{ number_format($item->price, 2) }}
                        </p>
                        <p class="{{ $theme['text']['caption'] }}">
                            Per item · {{ ucfirst($item->type) }}
                        </p>
                    </div>

                    <button
                        @click="open({{ $item->id }})"
                        class="mt-6 {{ $theme['buttons']['primary'] }}">
                        Purchase
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center {{ $theme['text']['body_secondary'] }}">
                No merchandise available at the moment.
            </div>
        @endforelse
    </div>

    {{-- ORDER MODAL (UNCHANGED) --}}
    <template x-if="openModal">
        <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-2xl p-6 w-full max-w-md space-y-6
            max-h-[90vh] overflow-y-auto">

                <h2 class="{{ $theme['text']['heading_secondary'] }}">
                    Confirm Purchase
                </h2>

                <template x-if="errors.length">
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            <template x-for="e in errors" :key="e">
                                <li x-text="e"></li>
                            </template>
                        </ul>
                    </div>
                </template>

                <template x-if="submitted">
                    <div class="bg-green-50 border border-green-200 rounded-xl p-5 text-green-800 space-y-3">
                        <p class="font-medium">✅ Order submitted successfully</p>
                        <p class="text-sm">Your merch order is awaiting verification.</p>

                        <button @click="close"
                                class="{{ $theme['buttons']['secondary'] }} w-full">
                            Close
                        </button>
                    </div>
                </template>

                <div x-show="!submitted" x-transition class="space-y-4">
                    <div>
                        <label class="{{ $theme['text']['caption'] }}">Your Name</label>
                        <input x-model="form.buyer_name"
                               class="w-full border rounded-lg px-3 py-2">
                    </div>

                    <div>
                        <label class="{{ $theme['text']['caption'] }}">Quantity</label>
                        <input type="number" min="1"
                               x-model.number="form.quantity"
                               class="w-full border rounded-lg px-3 py-2">
                    </div>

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
        Carefully follow the details below to complete your payment correctly.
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
                        <input x-model="form.reference"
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
                        <span x-show="!loading">Submit Order</span>
                        <span x-show="loading">Submitting…</span>
                    </button>

                    <button @click="close"
                            class="{{ $theme['buttons']['secondary'] }} w-full">
                        Cancel
                    </button>
<template x-if="cooldownActive && !submitted">
    <p class="text-xs text-slate-500 text-center">
        Please wait <span class="font-semibold" x-text="cooldownText"></span>
        before placing another order.
    </p>
</template>
                </div>

            </div>
        </div>
    </template>

</div>
</section>

<script>
function merchStore() {
    return {
        openModal: false,
        selectedId: null,
        paymentDetails: [],
        submitted: false,
        loading: false,
confirmed: false,
showGuide: false,
selectedDetail: null,
selectedMethodName: '',

cooldownUntil: null,
cooldownActive: false,
cooldownText: '',
        errors: [],
        form: {
            buyer_name: '',
            quantity: 1,
            payment_method_id: '',
            payment_detail_id: '',
            reference: '',
        },
        open(id) {
            this.selectedId = id;
            this.openModal = true;
            this.submitted = false;
            this.errors = [];
        },
        close() {
    this.openModal = false;
    this.loading = false;
    this.confirmed = false;
    this.showGuide = false;
    this.selectedDetail = null;
    this.selectedMethodName = '';
},
copyText(text) {
    if (!text) return;
    navigator.clipboard.writeText(text);
},

initCooldown() {
    const t = localStorage.getItem('merch_cooldown_until');
    if (t && Date.now() < t) {
        this.cooldownUntil = parseInt(t);
        this.cooldownActive = true;
        this.startCooldownTick();
    }
},

startCooldown() {
    this.cooldownUntil = Date.now() + (5 * 60 * 1000);
    localStorage.setItem('merch_cooldown_until', this.cooldownUntil);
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
            localStorage.removeItem('merch_cooldown_until');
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
    const method = @json($paymentMethods)
        .find(m => m.id == this.form.payment_method_id);

    this.paymentDetails = method ? method.details : [];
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
        async submit() {
            if (this.loading) return;
            this.loading = true;
            this.errors = [];

            const res = await fetch('{{ route('api.merch.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    merch_item_id: this.selectedId,
                    ...this.form
                })
            });

            const data = await res.json();
            this.loading = false;

            if (!data.ok) {
    this.errors = Object.values(data.errors || { error: [data.error] }).flat();
    return;
}

this.startCooldown();
this.submitted = true;
        }
    }
}
</script>
@endsection
