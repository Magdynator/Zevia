@extends('admin.layouts.app')

@section('title', 'Vendor Withdraw Requests')

@section('content')

<div class="space-y-8">

    {{-- Header --}}
    <div>
        <h1 class="text-4xl font-black text-primary">Vendor Withdrawals</h1>
        <p class="text-primary/60 text-lg">
            Review and approve vendor withdrawal requests
        </p>
    </div>

    {{-- Table --}}
    <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-primary/5 border-b border-primary/10">
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">Vendor</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">Amount</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">Status</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70">Requested At</th>
                        <th class="px-6 py-4 text-xs font-bold text-primary/70 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-primary/5">

                @forelse($requests as $request)
                    @php
                        $data = $request->data();
                        $status = $data['status'] ?? 'Pending';

                        $statusClass = match($status) {
                            'Approved' => 'bg-green-100 text-green-700',
                            'Rejected' => 'bg-red-100 text-red-700',
                            default => 'bg-amber-100 text-amber-700',
                        };
                    @endphp

                    <tr class="hover:bg-primary/5 transition">
                        {{-- Vendor --}}
                        <td class="px-6 py-5">
                            <div class="font-bold text-primary">
                                {{ $data['vendorName'] ?? 'Vendor' }}
                            </div>
                            <div class="text-xs text-primary/50">
                                ID: {{ $data['vendorId'] }}
                            </div>
                        </td>

                        {{-- Amount --}}
                        <td class="px-6 py-5 font-bold text-primary">
                            {{ $data['amount'] }} EGP
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-5">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                                {{ $status }}
                            </span>
                        </td>

                        {{-- Date --}}
                        <td class="px-6 py-5 text-sm text-primary/70">
                            {{ $data['createdAt'] ?? '-' }}
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-5 text-right">
                            @if($status === 'Pending')
                                <div class="flex justify-end gap-2">

                                    {{-- Approve --}}
                                    <form method="POST" action="{{ route('admin.vendor-withdraw.approve', $request->id()) }}">
                                        @csrf
                                        <button class="px-4 py-2 rounded-lg bg-green-600 text-white text-sm font-bold hover:bg-green-700">
                                            Approve
                                        </button>
                                    </form>

                                    {{-- Reject --}}
                                    <form method="POST" action="{{ route('admin.vendor-withdraw.reject', $request->id()) }}">
                                        @csrf
                                        <button class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-bold hover:bg-red-700">
                                            Reject
                                        </button>
                                    </form>

                                </div>
                            @else
                                <span class="text-sm text-primary/40">No actions</span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-primary/40">
                            No withdrawal requests found
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
