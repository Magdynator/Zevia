<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Kreait\Firebase\Factory;

class PaymentController extends Controller
{
    protected $firestore;

    public function __construct()
    {
        $this->firestore = (new Factory)
            ->withServiceAccount(base_path('storage/firebase/firebase.json'))
            ->createFirestore()
            ->database();
    }

    public function index()
    {
        $vendorID = session('firebase_uid');

        if (!$vendorID) {
            return redirect()->back()->with('error', 'Vendor session not found!');
        }

        // 🔹 Default values (IMPORTANT)
        $payments        = [];
        $totalEarnings   = 0;
        $pendingPayouts  = 0;
        $available       = 0;

        // 🔹 Get Vendor
        $vendorDoc = $this->firestore
            ->collection('Vendor')
            ->document($vendorID)
            ->snapshot();

        if (!$vendorDoc->exists()) {
            return view('vendor.financials', compact(
                'payments',
                'totalEarnings',
                'pendingPayouts',
                'available'
            ));
        }

        $vendorData = $vendorDoc->data();
        $paymentIDs = $vendorData['payments'] ?? [];

        // 🔹 لو مفيش payments → رجّع صفر
        if (!is_array($paymentIDs) || count($paymentIDs) === 0) {
            return view('vendor.financials', compact(
                'payments',
                'totalEarnings',
                'pendingPayouts',
                'available'
            ));
        }

        // 🔹 Loop payments
      foreach ($paymentIDs as $paymentID) {

    // ✅ حماية Firestore من ID فاضي أو بايظ
    if (!is_string($paymentID) || trim($paymentID) === '') {
        continue;
    }

    $paymentDoc = $this->firestore
        ->collection('payment')
        ->document($paymentID)
        ->snapshot();

    if (!$paymentDoc->exists()) continue;

    $p = $paymentDoc->data() ?? [];

    $amount = floatval($p['amount'] ?? 0);
    $status = $p['status'] ?? 'pending';

    $totalEarnings += $amount;

    if ($status === 'pending') {
        $pendingPayouts += $amount;
    } else {
        $available += $amount;
    }

    $payments[] = [
        'id'        => $paymentID,
        'amount'    => number_format($amount, 2),
        'method'    => $p['method'] ?? 'N/A',
        'date'      => $p['date'] ?? 'N/A',
        'status'    => ucfirst($status),
        'statusBg'  => $status === 'pending'
                        ? 'orange-100 text-orange-600'
                        : 'green-100 text-green-600',
    ];
}


        return view('vendor.financials', [
            'payments'        => $payments,
            'totalEarnings'   => number_format($totalEarnings, 2),
            'pendingPayouts'  => number_format($pendingPayouts, 2),
            'available'       => number_format($available, 2),
        ]);
    }
}
