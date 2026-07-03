@extends('layouts.admin')

@section('title', 'Bulk Email')

@section('content')
<div class="max-w-3xl space-y-6">

    <div>
        <h1 class="text-xl font-semibold">Bulk Email</h1>
        <p class="text-sm text-slate-600 mt-1">
            Paste emails (one per line or comma-separated). All emails are queued safely.
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.emails.send') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Subject</label>
            <input
                name="subject"
                required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring focus:ring-slate-200"
            >
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email Body</label>
            <textarea
                name="body"
                rows="6"
                required
                class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring focus:ring-slate-200"
            ></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Recipients</label>
            <textarea
                name="emails"
                rows="6"
                required
                placeholder="email1@example.com&#10;email2@example.com"
                class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm focus:ring focus:ring-slate-200"
            ></textarea>
        </div>

        <div class="pt-4">
            <button
                class="inline-flex items-center rounded-lg bg-slate-900 text-white px-5 py-2 text-sm font-medium hover:bg-slate-800">
                Queue Emails
            </button>
        </div>
    </form>

</div>
@endsection
