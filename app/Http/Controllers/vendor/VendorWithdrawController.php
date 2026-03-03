<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;

class VendorWithdrawController extends Controller
{
    protected $firestore;

    public function __construct()
    {
        $this->firestore = (new Factory)
            ->withServiceAccount(base_path('storage/firebase/firebase.json'))
            ->createFirestore()
            ->database();
    }

    // صفحة سحب الفلوس
public function index()
{
    $vendorId = session('firebase_uid');

    $requests = $this->firestore
        ->collection('vendorWithdrawRequests')
        ->where('vendorId', '=', $vendorId)
        ->documents();

    return view('vendor.withdraw.index', compact('requests'));
}



    // إنشاء طلب سحب جديد
    public function store(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:1',
    ]);

    $vendorId = session('firebase_uid');

    if (! $vendorId) {
        abort(403);
    }

    $vendorSnap = $this->firestore
        ->collection('Vendor')
        ->document($vendorId)
        ->snapshot();

    if (! $vendorSnap->exists()) {
        abort(404);
    }

    $vendor  = $vendorSnap->data();
    $balance = (float) ($vendor['balance'] ?? 0);
    $amount  = (float) $request->amount;

    // ❌ رصيد لا يكفي
    if ($amount > $balance) {
        return back()
            ->withErrors([
                'amount' => 'Insufficient balance'
            ])
            ->withInput();
    }

    // ✅ إنشاء طلب السحب
    $this->firestore->collection('vendorWithdrawRequests')->add([
        'vendorId'    => $vendorId,
        'vendorName'  => $vendor['Name'] ?? 'Vendor',
        'amount'      => $amount,
        'status'      => 'Pending',
        'createdAt'   => now()->toIso8601String(),
    ]);

    return back()->with('success', 'Withdrawal request submitted successfully');
}

}
