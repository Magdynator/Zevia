@extends('vendor.layouts.app')

@section('title', 'Bookings Management')

@section('content')

<div class="p-6 space-y-8">

    <!-- ================= Pending Approvals ================= -->
    <section>
        <h2 class="text-lg font-bold mb-4">Pending Approvals</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            @forelse($pendingBookings as $booking)
                <div class="bg-white dark:bg-[#241c1d] p-5 rounded-xl shadow-sm border border-black/5 border-l-4 border-l-accent-brass">

                    <!-- Header -->
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h4 class="font-bold text-base">
                                {{ $booking['providerName'] ?? 'Client' }}
                            </h4>
                            <p class="text-xs text-black/50">
                                {{ $booking['serviceName'] ?? 'Service' }}
                            </p>
                        </div>
                        <span class="text-[10px] font-bold text-black/40">
                            {{ \Carbon\Carbon::parse($booking['bookedAt'])->diffForHumans() }}
                        </span>
                    </div>

                    <!-- Event Date -->
                    <div class="flex items-center gap-2 text-xs text-black/60 mb-4">
                        <span class="material-symbols-outlined text-sm">calendar_today</span>
                        <span>
                            {{ \Carbon\Carbon::parse($booking['eventDate'])->format('F d, Y') }}
                        </span>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2">
                        <!-- Confirm -->
                        <form action="{{ route('vendor.bookings.updateApproval', $booking['id']) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="approvable_status" value="1">
                            <button type="submit"
                                class="w-full bg-primary text-white text-xs font-bold py-2 rounded-lg">
                                Confirm
                            </button>
                        </form>

                        <!-- Decline -->
                        <form action="{{ route('vendor.bookings.updateApproval', $booking['id']) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="approvable_status" value="0">
                            <button type="submit"
                                class="w-full bg-background-light text-black/60 text-xs font-bold py-2 rounded-lg border">
                                Decline
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm text-black/50 col-span-full">
                    No pending bookings.
                </p>
            @endforelse
        </div>
    </section>

    <!-- ================= My Bookings ================= -->
    <section>
        <h2 class="text-lg font-bold mb-4">My Bookings</h2>

        <div class="overflow-x-auto bg-white dark:bg-[#241c1d] rounded-xl border border-black/5">
            <table class="min-w-full divide-y divide-black/5">
                <thead class="bg-background-light">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-black/60 uppercase">Client</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-black/60 uppercase">Service</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-black/60 uppercase">Event Date</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-black/60 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-black/60 uppercase">Payment</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-black/60 uppercase">Price</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-black/60 uppercase">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-black/5">
                    @forelse($approvedBookings as $booking)
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium">
                                {{ $booking['providerName'] ?? 'Client' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-black/50">
                                {{ $booking['serviceName'] }}
                            </td>

                            <td class="px-6 py-4 text-sm text-black/50">
                                {{ \Carbon\Carbon::parse($booking['eventDate'])->format('F d, Y') }}
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                    Approved
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm">
                                @if($booking['payment_status'] ?? false)
                                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                        Paid
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                        Unpaid
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-sm text-black/50">
                                ${{ $booking['price'] ?? 0 }}
                            </td>

                            <td class="px-6 py-4 text-sm text-right">
                                <a href="#"
                                   class="text-primary font-bold text-xs hover:underline">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-sm text-center text-black/50">
                                No bookings found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@endsection
