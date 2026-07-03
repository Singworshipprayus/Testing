@props(['transaction'])

@if($transaction->status === 'pending')
    <form method="POST"
          action="{{ route('admin.support-transactions.verify', $transaction) }}">
        @csrf
        <button class="px-4 py-2 bg-emerald-600 text-white rounded text-sm">
            Verify
        </button>
    </form>

    <form method="POST"
          action="{{ route('admin.support-transactions.reject', $transaction) }}">
        @csrf
        <button class="px-4 py-2 bg-red-600 text-white rounded text-sm">
            Reject
        </button>
    </form>
@endif
