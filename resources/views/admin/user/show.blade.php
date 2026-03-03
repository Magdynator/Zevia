@extends('admin.layouts.app')

@section('title', 'User Details')

@section('content')

@php
    $name  = $user['name'] ?? 'Unknown User';
    $email = $user['email'] ?? '—';
@endphp

<div>

    {{-- ===== Header ===== --}}
    <div class="mb-8">
        <h1 class="text-primary text-4xl font-black">User Details</h1>
        <p class="text-primary/60 text-lg font-medium">
            View user information and activity
        </p>
    </div>

    {{-- ===== Overview ===== --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        {{-- Profile --}}
        <div class="bg-white rounded-xl border border-primary/10 p-6">
            <div class="flex items-center gap-4">
                <div class="size-14 rounded-full bg-primary/20 flex items-center justify-center font-black text-primary text-lg">
                    {{ strtoupper(mb_substr($name, 0, 1)) }}
                </div>

                <div>
                    <p class="text-lg font-bold text-primary">{{ $name }}</p>
                    <p class="text-sm text-primary/50">{{ $email }}</p>
                </div>
            </div>

            <div class="mt-6 text-sm text-primary/70 space-y-2">
                <p><span class="font-bold">User ID:</span> {{ $user['userId'] ?? $user['id'] }}</p>
                <p><span class="font-bold">Booked Services:</span> {{ $user['Num_of_booked_servies'] ?? 0 }}</p>
                <p>
                    <span class="font-bold">Booked Plans:</span>
                    {{ $user['plans']['Num_of_booked_plans'] ?? 0 }}
                </p>
            </div>
        </div>

        {{-- Services --}}
        <div class="bg-white rounded-xl border border-primary/10 p-6">
            <h3 class="text-primary font-black text-lg mb-4">Services</h3>

            <p class="text-sm text-primary/70">
                Service ID:
                <span class="font-bold">
                        {{ $user['servies_Id'] ?? '—' }}
                </span>
            </p>
        </div>

        {{-- Plans --}}
        <div class="bg-white rounded-xl border border-primary/10 p-6">
            <h3 class="text-primary font-black text-lg mb-4">Plans</h3>

            <p class="text-sm text-primary/70">
                Plan ID:
                <span class="font-bold">
                    {{ $user['plans']['plan_id'] ?? '—' }}
                </span>
            </p>
        </div>

    </div>

    {{-- ===== National ID ===== --}}
    <div class="bg-white rounded-xl border border-primary/10 p-6 mb-8">
        <h3 class="text-primary font-black text-lg mb-6">
            National ID Verification
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm text-primary/70">

            <div>
                <p class="font-bold">National ID</p>
                <p>{{ $user['National_Id'] ?? 'Not provided' }}</p>
            </div>

            <div>
                <p class="font-bold mb-2">Front Image</p>
                @if(!empty($user['National_Id_pic_front']))
                    <img src="{{ $user['National_Id_pic_front'] }}" class="rounded-lg border">
                @else
                    <p class="text-primary/40">—</p>
                @endif
            </div>

            <div>
                <p class="font-bold mb-2">Back Image</p>
                @if(!empty($user['National_Id_pic_back']))
                    <img src="{{ $user['National_Id_pic_back'] }}" class="rounded-lg border">
                @else
                    <p class="text-primary/40">—</p>
                @endif
            </div>

        </div>
    </div>

    {{-- ===== Payments ===== --}}
    <div class="bg-white rounded-xl border border-primary/10 p-6">
        <h3 class="text-primary font-black text-lg mb-6">Payments</h3>

        @if(empty($user['payments']) || !is_array($user['payments']))
            <p class="text-sm text-primary/40">No payments recorded.</p>
        @else
            <ul class="text-sm text-primary/70 space-y-2">
                @foreach($user['payments'] as $payment)
                    <li>• {{ $payment ?: '—' }}</li>
                @endforeach
            </ul>
        @endif
    </div>

</div>

@endsection
