<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;

class AdminVendorWithdrawController extends Controller
{
    protected $firestore;

    public function __construct()
    {
        $this->firestore = (new Factory)
            ->withServiceAccount(base_path('storage/firebase/firebase.json'))
            ->createFirestore()
            ->database();
    }

    // عرض كل طلبات السحب
    public function index()
    {
        $requests = $this->firestore->collection('vendorWithdrawRequests')->documents();

        return view('admin.vendor-withdraw.index', [
            'requests' => $requests
        ]);
    }

    // قبول الطلب
    public function approve(Request $request, $id)
    {
        $reqRef = $this->firestore->collection('vendorWithdrawRequests')->document($id);
      
        $reqSnapshot = $reqRef->snapshot();

        if (!$reqSnapshot->exists()) abort(404);

        $reqData = $reqSnapshot->data();

        $vendorRef = $this->firestore->collection('Vendor')->document($reqData['vendorId']);
        $vendorSnapshot = $vendorRef->snapshot();
        $vendorData = $vendorSnapshot->data();

        $balance = $vendorData['balance'] ?? 0;

        if ($reqData['amount'] > $balance) {
            return back()->with('error', 'Insufficient balance in vendor account');
        }

        // خصم المبلغ من الفيندر
        $vendorRef->update([
            ['path' => 'balance', 'value' => $balance - $reqData['amount']]
        ]);

        // تحديث حالة الطلب
        $reqRef->update([
            ['path' => 'status', 'value' => 'Approved'],
            ['path' => 'approvedAt', 'value' => now()->toDateTimeString()],
        ]);

        return back()->with('success', 'Withdrawal approved');
    }

    // رفض الطلب
    public function reject(Request $request, $id)
    {
        $reqRef = $this->firestore->collection('vendorWithdrawRequests')->document($id);
        $reqRef->update([
            ['path' => 'status', 'value' => 'Rejected'],
            ['path' => 'adminNotes', 'value' => $request->adminNotes ?? '']
        ]);

        return back()->with('success', 'Withdrawal rejected');
    }
}
