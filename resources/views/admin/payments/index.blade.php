@extends('admin.layouts.app')

@section('title', 'Payments Management')

@section('content')

<div>

    <h1 class="text-4xl font-black text-primary mb-6">Payments Management</h1>
    <p class="text-primary/60 mb-8">Approve or reject payments made by users via InstaPay.</p>

    <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 shadow-sm overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-primary/5 border-b border-primary/10">
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">User</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">Service</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">Vendor</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">Price</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">Receipt</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary/5">

                    @forelse($payments as $payment)
                        <tr class="hover:bg-rose-pale/20 transition-colors group">
                            <td class="px-6 py-5">{{ $payment['user_name'] }}</td>
                            <td class="px-6 py-5">{{ $payment['serviceName'] ?? 'N/A' }}</td>
                            <td class="px-6 py-5">{{ $payment['providerName'] ?? 'N/A' }}</td>
                            <td class="px-6 py-5">${{ $payment['price'] ?? 0 }}</td>
                            <td class="px-6 py-5">
                                @if(!empty($payment['payment_receipt_url']))
                                    <a href="{{ $payment['payment_receipt_url'] }}" target="_blank" class="text-primary font-bold underline">View</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-6 py-5">
                                @php
                                    $status = $payment['approvable_status'] ?? false;
                                    $statusClass = $status ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusClass }}">
                                    {{ $status ? 'Approved' : 'Pending' }}
                                </span>
                            </td>
                            <td class="px-6 py-5 text-right flex gap-2 justify-end">
                                
                                @if(empty($payment['payment_status']) || !$payment['payment_status'])
                                    <form action="{{ route('admin.payments.approve', $payment['id']) }}" method="GET">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-green-500 text-white rounded-lg text-xs font-bold hover:scale-[1.02] transition-all">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.payments.reject', $payment['id']) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded-lg text-xs font-bold hover:scale-[1.02] transition-all">Reject</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-primary/50">No payments found</td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
