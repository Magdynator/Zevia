@extends('admin.layouts.app')

@section('title', 'Approve Payment')

@section('content')
<main class="max-w-lg mx-auto px-4 py-8">

    <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center gap-1 mb-6 text-primary font-semibold">
        <span class="material-symbols-outlined">arrow_back</span> Back
    </a>

    <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 shadow-sm p-6 space-y-6">

        <h1 class="text-xl font-black text-primary">Approve Payment</h1>
        <p class="text-sm text-primary/60">User: {{ $payment['userName'] }} | Service: {{ $payment['serviceName'] ?? 'N/A' }}</p>

        <div class="space-y-3">
            <p class="text-sm font-semibold text-primary/70">Vendor: {{ $payment['providerName'] ?? 'N/A' }}</p>
            <p class="text-sm font-semibold text-primary/70">Price: ${{ $payment['price'] ?? 0 }}</p>
            <p class="text-sm font-semibold text-primary/70">Receipt:</p>
            @if(!empty($payment['payment_receipt_url']))
                <a href="{{ $payment['payment_receipt_url'] }}" target="_blank" class="text-primary underline">View Receipt</a>
            @else
                <span class="text-primary/40">Not uploaded</span>
            @endif
        </div>

        <!-- Form to input transaction_id -->
        <form action="{{ route('admin.payments.approve', $payment['id']) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-primary mb-1">Transaction ID</label>
                <input type="text" name="transaction_id" class="w-full border border-primary/30 rounded-lg px-3 py-2 text-primary focus:ring-primary" required>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="px-6 py-2 bg-green-500 text-white rounded-lg font-bold hover:scale-[1.02] transition-all">Approve</button>

                <a href="{{ route('admin.payments.reject', $payment['id']) }}" class="px-6 py-2 bg-red-500 text-white rounded-lg font-bold hover:scale-[1.02] transition-all">Reject</a>
            </div>
        </form>
    </div>
</main>
@endsection
