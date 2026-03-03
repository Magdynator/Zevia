@extends('admin.layouts.app')

@section('title', 'Vendor Management')

@section('content')

<div>

    <!-- Vendors Table -->
    <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 shadow-sm overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-primary/5 border-b border-primary/10">
                
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70">Vendor Name / Business</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70">Category</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70">Location</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70">Status</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70">Verification Tier</th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary/5">

                    @forelse($vendors as $vendor)
                        @php $vendorShowUrl = route('admin.vendor.show', $vendor['id']); @endphp
                        <tr class="hover:bg-rose-pale/20 transition-colors group">
                            
                            <!-- Vendor -->
                            <td class="px-6 py-5 flex items-center gap-3">
                                <div class="size-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary font-bold text-sm overflow-hidden border border-primary/10 shadow-sm"
                                     style="background-image: url('{{ $vendor['Profile_Pic'] ?? '' }}'); background-size: cover;">
                                    @if(empty($vendor['Profile_Pic']))
                                        {{ strtoupper(substr($vendor['Name'] ?? 'V', 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-primary">{{ $vendor['Name'] ?? 'Unnamed Vendor' }}</div>
                                    <div class="text-xs text-primary/50">{{ $vendor['email'] ?? 'No email' }}</div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="px-6 py-5">
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-pale text-primary text-xs font-bold">
                                    <span class="material-symbols-outlined text-sm">{{ $vendor['category_icon'] ?? 'storefront' }}</span>
                                    {{ $vendor['Field'] ?? 'General' }}
                                </div>
                            </td>

                            <!-- Location -->
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-1 text-sm text-primary/80">
                                    <span class="material-symbols-outlined text-[16px]">location_on</span>
                                    {{ $vendor['location'] ?? 'Unknown' }}
                                </div>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-5">
                                @php
                                    $status = $vendor['status'] ??  'Inactive';
                                    $statusClass = $status === 'Active'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $statusClass }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <!-- Verification -->
                            <td class="px-6 py-5">
                                @php
                                    $tier = $vendor['verification_tier'] ?? 'Standard';
                                    $tierClass = $tier === 'Premium Plus'
                                        ? 'bg-primary text-white border border-primary'
                                        : 'bg-rose-deep/20 text-primary border border-rose-deep/40';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $tierClass }}">
                                    {{ $tier }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-5 text-right">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <!-- View Details Button -->
                                    <a href="{{ $vendorShowUrl }}" class="p-2 text-primary hover:bg-primary/10 rounded-lg" title="View Details">
                                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                                    </a>
                                    <!-- Edit Button (optional) -->
                                    <button onclick="window.location.href='{{ route('admin.vendor.editStatus', ['vendorId' => $vendor['id']]) }}'" class="p-2 text-primary hover:bg-primary/10 rounded-lg" title="Edit">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-sm text-primary/50">
                                No vendors found
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
