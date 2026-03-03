@extends('admin.layouts.app')

@section('title', 'User Management')

@section('content')

<div>

    {{-- ================= Header ================= --}}
    <div class="mb-8">
        <h1 class="text-primary dark:text-rose-pale text-4xl font-black">
            User Management
        </h1>
        <p class="text-primary/60 dark:text-[#7e6d6e] text-lg font-medium">
            Manage registered users and their verification status.
        </p>
    </div>

    {{-- ================= Users Table ================= --}}
    <div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 shadow-sm overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-primary/5 border-b border-primary/10">
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70">
                            User
                        </th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70">
                            Wedding Plan
                        </th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70">
                            Location
                        </th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70">
                            Verification
                        </th>
                        <th class="px-6 py-4 text-xs font-bold uppercase tracking-widest text-primary/70 text-right">
                            Actions
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-primary/5">

                    @forelse($users as $user)

                        @php
                            $verified = $user['verification'] === 'Verified';
                        @endphp

                        <tr class="hover:bg-rose-pale/20 transition">

                            {{-- User --}}
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="size-10 rounded-full bg-primary/20
                                               flex items-center justify-center
                                               font-bold text-primary text-sm">
                                        {{ strtoupper(substr($user['name'], 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="text-sm font-bold text-primary">
                                            {{ $user['name'] }}
                                        </p>
                                        <p class="text-xs text-primary/50">
                                            {{ $user['email'] }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            {{-- Wedding --}}
                            <td class="px-6 py-5 text-sm text-primary/70">
                                {{ $user['wedding_date'] ?? '—' }}
                            </td>

                            {{-- Location --}}
                            <td class="px-6 py-5 text-sm text-primary/70">
                                {{ $user['location'] ?? '—' }}
                            </td>

                            {{-- Verification --}}
                            <td class="px-6 py-5">
                                <span
                                    class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold
                                    {{ $verified
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-gray-100 text-gray-600'
                                    }}">
                                    {{ $user['verification'] }}
                                </span>
                            </td>
                            {{-- Actions --}}
                            <td class="px-6 py-5 text-right">
                                <a href="{{ route('admin.users.show', $user['id']) }}"
                                   class="inline-flex items-center gap-1
                                          px-3 py-1.5 rounded-lg
                                          text-xs font-bold
                                          bg-primary/10 text-primary
                                          hover:bg-primary/20 transition">
                                    <span class="material-symbols-outlined text-[18px]">
                                        visibility
                                    </span>
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="5"
                                class="px-6 py-10 text-center text-primary/40 text-sm">
                                No users found
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection
