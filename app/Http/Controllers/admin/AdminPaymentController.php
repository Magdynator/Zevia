<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;

class AdminPaymentController extends Controller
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
    $bookedServices = $this->firestore->collection('bookedServices')->documents();
    $payments = [];

    foreach ($bookedServices as $doc) {
        if ($doc->exists()) {
            $data = $doc->data();

            if (!empty($data['payment_receipt_url'])) { // بس اللي رفعوا فاتورة

                // 🔹 جلب اسم اليوزر حسب userId
                $userName = 'Unknown User';
                $userId = $data['userId'] ?? null;

                if ($userId) {
                    $userDoc = $this->firestore->collection('user')->document($userId)->snapshot();
                    if ($userDoc->exists()) {
                        $userName = $userDoc->data()['name'] ?? 'Unnamed';
                    }
                }

                // Merge البيانات مع إضافة اسم اليوزر
                $payments[] = array_merge(['id' => $doc->id(), 'user_name' => $userName], $data);
            }
        }
    }

    return view('admin.payments.index', compact('payments'));
}
public function showApproveForm($id)
{
    // جلب بيانات الـ booked service
    $docRef = $this->firestore->collection('bookedServices')->document($id);
    $snapshot = $docRef->snapshot();

    if (!$snapshot->exists()) abort(404);

    $payment = array_merge(['id' => $id], $snapshot->data());

    // جلب بيانات اليوزر باستخدام userId
    $userId = $payment['userId'] ?? null;
    $userName = 'Unknown User';

    if ($userId) {
        $userSnapshot = $this->firestore->collection('user')->document($userId)->snapshot();
        if ($userSnapshot->exists()) {
            $userData = $userSnapshot->data();
            $userName = $userData['name'] ?? $userName;
        }
    }

    // إضافة اسم اليوزر للـ payment
    $payment['userName'] = $userName;

    return view('admin.payments.approve', compact('payment'));
}

public function approve(Request $request, $id)
{
    // 1️⃣ جلب الـ booked service
    $docRef = $this->firestore->collection('bookedServices')->document($id);
    $snapshot = $docRef->snapshot();

    if (!$snapshot->exists()) abort(404);

    $payment = $snapshot->data();

    // 2️⃣ تحديث حالة الدفع
    $docRef->update([
        ['path' => 'payment_status', 'value' => true],
        ['path' => 'transaction_id', 'value' => $request->transaction_id],
        ['path' => 'approved_at', 'value' => now()->toDateTimeString()],
    ]);

    // 3️⃣ جلب بيانات الـ vendor
    $vendorId = $payment['providerId'] ?? null; // أو 'vendor_id' حسب الجدول
    if ($vendorId) {
        $vendorRef = $this->firestore->collection('Vendor')->document($vendorId);
        $vendorSnapshot = $vendorRef->snapshot();
        if ($vendorSnapshot->exists()) {
            $vendorData = $vendorSnapshot->data();
            $currentBalance = $vendorData['balance'] ?? 0;
            $newBalance = $currentBalance + ($payment['price'] ?? 0);

            // 4️⃣ تحديث رصيد الـ vendor
            $vendorRef->update([
                ['path' => 'balance', 'value' => $newBalance]
            ]);
        }
    }

    return redirect()->route('admin.payments.index')
                     ->with('success', 'Payment approved and vendor balance updated.');
}

}
