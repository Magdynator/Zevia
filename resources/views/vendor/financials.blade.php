@extends('vendor.layouts.app')

@section('content')
<div class="p-6 space-y-8">

    {{-- Page Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-gray-800">Financials</h1>
            <p class="text-sm text-gray-500">Track your earnings and payments</p>
        </div>

     <a href="{{ route('vendor.withdraw.index') }}"
   class="bg-primary text-white px-5 py-2 rounded-lg text-sm font-bold hover:bg-primary/90 transition inline-block">
    Withdraw
</a>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-xs font-bold text-gray-500 uppercase">Total Earnings</p>
            <h3 class="text-2xl font-black text-gray-800 mt-2">
                {{ $totalEarnings }}
            </h3>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-xs font-bold text-gray-500 uppercase">Pending Payouts</p>
            <h3 class="text-2xl font-black text-orange-600 mt-2">
                {{ $pendingPayouts }}
            </h3>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-xs font-bold text-gray-500 uppercase">Available Balance</p>
            <h3 class="text-2xl font-black text-green-600 mt-2">
                ${{ $available }}
            </h3>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm">
            <p class="text-xs font-bold text-gray-500 uppercase">Payments Count</p>
            <h3 class="text-2xl font-black text-gray-800 mt-2">
                {{ count($payments) }}
            </h3>
        </div>

    </div>

    {{-- Transactions Table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">

        <div class="px-6 py-4 border-b">
            <h2 class="font-extrabold text-gray-800">Transactions</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Reference</th>
                        <th class="px-6 py-3">Method</th>
                        <th class="px-6 py-3">Amount</th>
                        <th class="px-6 py-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y text-sm text-gray-700">

                @forelse($payments as $payment)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            {{ $payment['date'] }}
                        </td>

                        <td class="px-6 py-4 text-gray-400">
                            {{ $payment['id'] }}
                        </td>

                        <td class="px-6 py-4 font-semibold">
                            {{ $payment['method'] }}
                        </td>

                        <td class="px-6 py-4 font-bold text-primary">
                            ${{ $payment['amount'] }}
                        </td>

                        <td class="px-6 py-4">
                            <span
                                class="px-3 py-1 rounded-full text-[11px] font-bold
                                {{ $payment['statusTxt'] }}
                                bg-{{ $payment['statusBg'] }}">
                                {{ $payment['status'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-400">
                            No payments found
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
