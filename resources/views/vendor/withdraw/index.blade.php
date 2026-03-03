@extends('vendor.layouts.app')

@section('title', 'Withdraw Funds')

@section('content')
<div class="max-w-lg mx-auto p-6 space-y-6">

    <h2 class="text-xl font-bold text-primary">Request Withdrawal</h2>

    <form action="{{ route('vendor.withdraw.store') }}" method="POST" class="space-y-4">
    @csrf

    <label class="block">
        <span class="text-sm font-semibold text-primary">Amount</span>

        <input
            type="number"
            name="amount"
            step="0.01"
            value="{{ old('amount') }}"
            required
            class="form-input w-full rounded-lg border border-primary/20 p-2"
        />
    </label>

    @error('amount')
        <p class="text-red-600 text-sm font-semibold mt-1">
            {{ $message }}
        </p>
    @enderror
    @if(session('success'))
    <div class="p-3 bg-green-100 text-green-800 rounded-lg text-sm font-bold">
        {{ session('success') }}
    </div>
@endif


    <button
        type="submit"
        class="px-6 py-2 bg-primary text-white rounded-lg font-bold"
    >
        Submit Request
    </button>
</form>


    <h3 class="text-lg font-bold text-primary mt-6">Previous Requests</h3>
    <ul class="space-y-2">
        @foreach($requests as $req)
            @php $data = $req->data(); @endphp
            <li class="p-4 border rounded-lg flex justify-between items-center">
                <span>{{ $data['amount'] }} USD</span>
                <span class="text-sm font-bold 
                    {{ $data['status'] === 'Approved' ? 'text-green-700' : ($data['status'] === 'Rejected' ? 'text-red-700' : 'text-amber-700') }}">
                    {{ $data['status'] }}
                </span>
            </li>
        @endforeach
    </ul>

</div>
@endsection
