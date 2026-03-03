<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Kreait\Firebase\Factory;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    protected $firestore;

    public function __construct()
    {
        $this->firestore = (new Factory)
            ->withServiceAccount(base_path('storage/firebase/firebase.json'))
            ->createFirestore()
            ->database();
    }

    /**
     * Admin Dashboard
     */
    public function index()
    {
        /** 🔹 Pending Vendors */
        $vendors = collect();

        $documents = $this->firestore
            ->collection('Vendor') // ✅ نفس الاسم المستخدم في الداشبورد
            ->where('Active', '==', false)
            ->documents();
        
        foreach ($documents as $doc) {
            if ($doc->exists()) {
                $vendors->push([
                    'id' => $doc->id(),
                    ...$doc->data(),
                ]);
            }
        }

        /** 🔹 Revenue Analytics */
        $revenue = $this->getRevenueAnalytics();
        $recentActivities = $this->getRecentActivity(5);


        return view('admin.dashboard', [
            'vendors'              => $vendors,
            'pendingVendorsCount'  => $vendors->count(),
            'revenue'              => $revenue,
            'recentActivities' => $recentActivities,
        ]);
    }

    /**
     * Approve Vendor
     */
    public function approve($vendorId)
    {
        $this->firestore
            ->collection('Vendor')
            ->document($vendorId)
            ->update([
                ['path' => 'Active', 'value' => true],
                ['path' => 'updated_at', 'value' => now()->toISOString()],
            ]);
            $vendor = $this->firestore
            ->collection('Vendor') // ✅ نفس الاسم المستخدم في الداشبورد
            ->document($vendorId);
            $vendorname = $vendor->snapshot()->data()['Name'] ?? 'Vendor';
            $this->logActivity(
                    "Approved vendor: " . $vendorname,
                    'vendor_approval',
                    session("admin")['uid'] ?? null, // admin ID لو موجود
              null,
            $vendorId,
              'check_circle',
             'green'
            );

        return back()->with('success', 'Vendor approved successfully');
    }

    /**
     * Reject Vendor
     */
    public function reject($vendorId)
    {
        $this->firestore
            ->collection('Vendor')
            ->document($vendorId)
            ->update([
                ['path' => 'Active', 'value' => false],
                ['path' => 'Notes', 'value' => 'Rejected by admin'],
                ['path' => 'updated_at', 'value' => now()->toISOString()],
            ]);
            $this->logActivity(
    "Rejected vendor: " . $vendorId,
    'vendor_approval',
    auth()->user()->id ?? null, // admin ID لو موجود
    null,
    $vendorId,
    'cancel',
    'red'
);

        return back()->with('error', 'Vendor rejected');
    }

    /**
     * Revenue Analytics (Last 30 Days – Weekly)
     */
    /**
 * Revenue Analytics (Last 30 Days – Weekly)
 */
private function getRevenueAnalytics()
{
    $documents = $this->firestore
        ->collection('bookedServices')
        ->documents();

    $startDate = Carbon::now()->subDays(30);

    $weeklyRevenue = [];
    $total = 0;

    foreach ($documents as $doc) {
        if (! $doc->exists()) {
            continue;
        }

        $booking = $doc->data();

        // ✅ شروط احتساب الإيراد
        if (
            ($booking['approvable_status'] ?? false) !== true ||
            ($booking['payment_status'] ?? false) !== true ||
            empty($booking['price']) ||
            empty($booking['bookedAt'])
        ) {
            continue;
        }

        try {
            $createdAt = Carbon::parse($booking['bookedAt']);
        } catch (\Exception $e) {
            continue;
        }

        if ($createdAt->lt($startDate)) {
            continue;
        }

        $price = (float) $booking['price'];
        $total += $price;

        $weekKey = $createdAt->startOfWeek()->format('Y-m-d');
        $weeklyRevenue[$weekKey] = ($weeklyRevenue[$weekKey] ?? 0) + $price;
    }

    // 🔹 Normalize last 5 weeks
    $chart = [];
    for ($i = 4; $i >= 0; $i--) {
        $week = Carbon::now()->subWeeks($i)->startOfWeek()->format('Y-m-d');
        $chart[] = round($weeklyRevenue[$week] ?? 0, 2);
    }

    return [
        'chart' => $chart,
        'total' => round($total, 2),
    ];
}

    private function getRecentActivity($limit = 5)
{
    $collection = $this->firestore->collection('system_activity');
    $documents = $collection->orderBy('timestamp', 'DESC')->limit($limit)->documents();

    $activities = [];
    foreach ($documents as $doc) {
        if ($doc->exists()) {
            $activities[] = $doc->data();
        }
    }

    return $activities;
}

}
