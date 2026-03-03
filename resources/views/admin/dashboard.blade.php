@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')



{{-- ================= Header ================= --}}
<div class="flex flex-wrap justify-between items-end gap-6 mb-8">
    <div class="flex flex-col gap-2">
        <p class="text-primary dark:text-rose-pale text-4xl font-black">
            Executive Overview
        </p>
        <p class="text-primary/60 dark:text-[#7e6d6e] text-lg font-medium">
            Platform-wide metrics and administrative oversight.
        </p>
    </div>

    <div class="flex gap-3">
        <button class="h-11 px-6 rounded-lg bg-rose-pale text-primary text-sm font-bold hover:bg-rose-deep transition">
            <span class="material-symbols-outlined mr-2">download</span>
            Export Report
        </button>

        <button class="h-11 px-6 rounded-lg bg-primary text-white text-sm font-bold shadow hover:scale-[1.02] transition">
            <span class="material-symbols-outlined mr-2">add_chart</span>
            New Campaign
        </button>
    </div>
</div>

{{-- ================= Revenue ================= --}}
<div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 p-6 mb-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h3 class="text-lg font-bold text-primary">Revenue Analytics</h3>
            <p class="text-2xl font-extrabold text-primary">
                ${{ number_format($revenue['total'] ?? 0) }}
            </p>
        </div>

        <div class="flex gap-2">
            <button class="chart-tab active" data-range="30">30D</button>
            <button class="chart-tab" data-range="7">7D</button>
            <button class="chart-tab" data-range="365">12M</button>
        </div>
    </div>

    {{-- Chart --}}
    <div class="h-56 w-full relative">
        <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full">
            <defs>
                <linearGradient id="revGradient" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#7F3C41" stop-opacity="0.25"/>
                    <stop offset="100%" stop-color="#7F3C41" stop-opacity="0"/>
                </linearGradient>
            </defs>

            {{-- Filled area --}}
            <path id="revenue-fill"
                  fill="url(#revGradient)"
                  d="" />

            {{-- Line --}}
            <path id="revenue-line"
                  fill="none"
                  stroke="#7F3C41"
                  stroke-width="2"
                  vector-effect="non-scaling-stroke"
                  d="" />
        </svg>

        {{-- X Axis --}}
        <div class="absolute bottom-0 left-0 right-0 flex justify-between text-[10px] text-primary/40 px-2">
            <span>W1</span><span>W2</span><span>W3</span><span>W4</span><span>W5</span>
        </div>
    </div>
</div>


{{-- ================= Main Grid ================= --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">

{{-- ================= Pending Vendors ================= --}}
<div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/5 shadow-sm overflow-hidden">

    <div class="p-5 border-b border-primary/5 flex justify-between items-center">
        <h3 class="flex items-center gap-2 text-sm font-semibold text-primary">
            <span class="material-symbols-outlined">storefront</span>
            Pending Vendor Approvals
        </h3>

        <span class="bg-primary/5 text-primary text-xs font-bold px-2 py-0.5 rounded-full">
            {{ $vendors->count() }} new
        </span>
    </div>

    <div class="divide-y divide-primary/5">
        @forelse($vendors as $vendor)
            <div class="p-5 flex justify-between items-center hover:bg-primary/5 transition">

                <div class="flex items-center gap-3">
                    <div class="size-9 bg-primary/10 rounded-md flex items-center justify-center font-bold text-primary">
                        {{ strtoupper(substr($vendor['Name'] ?? 'V', 0, 1)) }}
                    </div>

                    <div>
                        <p class="text-sm font-semibold">
                            {{ $vendor['Name'] ?? 'Unnamed Vendor' }}
                        </p>
                        <p class="text-xs text-primary/50">
                            {{ $vendor['Field'] ?? 'Vendor' }} • {{ $vendor['city'] ?? 'Unknown' }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-2">
                    <form method="POST" action="{{ route('admin.vendor.approve', $vendor['id']) }}">
                        @csrf
                        <button class="text-green-600 hover:bg-green-100 p-1.5 rounded">
                            <span class="material-symbols-outlined">check_circle</span>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.vendor.reject', $vendor['id']) }}">
                        @csrf
                        <button class="text-primary/40 hover:bg-primary/10 p-1.5 rounded">
                            <span class="material-symbols-outlined">cancel</span>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-6 text-center text-sm text-primary/50">
                No pending vendor requests
            </div>
        @endforelse
    </div>

    <a href="{{ route('admin.vendors.index') }}"
       class="block py-3 text-center text-xs font-bold text-primary/60 hover:text-primary">
        View all requests
    </a>
</div>

{{-- ================= Activity ================= --}}
<div class="bg-white dark:bg-background-dark/40 rounded-xl border border-primary/10 shadow-sm overflow-hidden">
    <div class="p-5 border-b border-primary/10">
        <h3 class="font-bold text-primary flex gap-2">
            <span class="material-symbols-outlined">history</span>
            Recent System Activity
        </h3>
    </div>

    <div class="p-4 space-y-4">
        @forelse($recentActivities as $activity)
            <div class="flex gap-3">
                <div class="size-2 mt-1.5 rounded-full bg-{{ $activity['color'] ?? 'primary' }} flex-shrink-0"></div>
                <div>
                    <p class="text-sm text-primary/80">{!! $activity['message'] !!}</p>
                    <p class="text-[10px] text-primary/40 font-bold uppercase">
                        {{ \Carbon\Carbon::parse($activity['timestamp'])->diffForHumans() }}
                    </p>
                </div>
            </div>
        @empty
            <p class="text-center text-sm text-primary/50">No recent activities</p>
        @endforelse
    </div>

    {{-- <a class="block p-3 text-center text-xs font-bold text-primary/60 bg-primary/5 hover:text-primary transition-colors border-t border-primary/5" href="{{ route('admin.activities.index') }}">
        View Full Audit Logs
    </a> --}}
</div>


</div>

{{-- ================= Stats ================= --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
@php
    $stats = [
        ['payments', 'Global Revenue', '$' . number_format($revenue['total'] ?? 0)],
        ['favorite', 'Active Weddings', '—'],
        ['query_stats', 'Vendor Conversion', '—'],
        ['star', 'Avg Rating', '4.8 / 5'],
    ];
@endphp

@foreach($stats as [$icon, $label, $value])
    <div class="bg-white/80 p-5 rounded-xl border border-primary/10 flex gap-4">
        <div class="size-12 bg-primary/10 rounded-full flex items-center justify-center">
            <span class="material-symbols-outlined text-primary">{{ $icon }}</span>
        </div>
        <div>
            <p class="text-xs font-bold text-primary/50 uppercase">{{ $label }}</p>
            <p class="text-xl font-extrabold text-primary">{{ $value }}</p>
        </div>
    </div>
@endforeach
</div>

<script>
const revenueData = {
    7: @json($revenue['chart_7d'] ?? []),
    30: @json($revenue['chart'] ?? []), // chart default 30D
    365: @json($revenue['chart_12m'] ?? [])
};

// helper لبناء المسار
function buildPath(data) {
    if (!data.length) return {line: '', fill: ''};

    const max = Math.max(...data, 1);
    const stepX = 100 / (data.length - 1);

    let line = '';
    let fill = 'M 0 100 ';

    data.forEach((val, i) => {
        const x = i * stepX;
        const y = 100 - (val / max * 80);
        line += `${i === 0 ? 'M' : 'L'} ${x} ${y} `;
        fill += `L ${x} ${y} `;
    });

    fill += 'L 100 100 Z';
    return { line, fill };
}

// render chart
function renderChart(range) {
    const data = revenueData[range] || [];
    const { line, fill } = buildPath(data);

    document.getElementById('revenue-line').setAttribute('d', line);
    document.getElementById('revenue-fill').setAttribute('d', fill);
}

// set up button clicks
document.querySelectorAll('.chart-tab').forEach(btn => {
    btn.addEventListener('click', () => {
        // remove active from all
        document.querySelectorAll('.chart-tab').forEach(b => b.classList.remove('active'));
        // set active to clicked
        btn.classList.add('active');

        // render chart
        const range = btn.dataset.range;
        renderChart(range);
    });
});

// initial render
renderChart(30); // default 30D
</script>


@endsection
