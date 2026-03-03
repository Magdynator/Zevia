<?php

namespace App\Http\Controllers\vendor\service;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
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
     * Show vendor packages (main services page)
     */
    public function index()
    {
        // جلب الـ vendor UUID من session
        $vendorID = session('firebase_uid'); 
        if (!$vendorID) {
            return redirect()->back()->with('error', 'Vendor session not found!');
        }

        $vendorRef = $this->firestore->collection('Vendor')->document($vendorID);
        $vendorDoc = $vendorRef->snapshot();

        if (!$vendorDoc->exists()) {
            return redirect()->back()->with('error', 'Vendor not found!');
        }

        $vendorData = $vendorDoc->data() ?? [];
        $packages = [];

        if (isset($vendorData['packages']) && is_array($vendorData['packages'])) {
            ksort($vendorData['packages']); // ترتيب الـ packages حسب keys
            $packages = array_values($vendorData['packages']);
        }

        return view('vendor.services', [
            'packages' => $packages,
            'vendor'   => $vendorData
        ]);
    }

    /**
     * Store / add new packages
     */
    public function store(Request $request)
    {
        $request->validate([
            'packages.*.name'        => 'required|string|max:255',
            'packages.*.description' => 'required|string',
            'packages.*.price'       => 'required|numeric|min:0',
            'packages.*.cover_image' => 'image|max:5120', // max 5MB
        ]);

        $vendorID = session('firebase_uid'); 
        if (!$vendorID) {
            return redirect()->back()->with('error', 'Vendor session not found!');
        }

        $vendorRef = $this->firestore->collection('Vendor')->document($vendorID);
        $vendorDoc = $vendorRef->snapshot();
        if (!$vendorDoc->exists()) {
            return redirect()->back()->with('error', 'Vendor not found!');
        }

        $existingPackages = [];
        $vendorData = $vendorDoc->data() ?? [];
        if (isset($vendorData['packages']) && is_array($vendorData['packages'])) {
            $existingPackages = $vendorData['packages'];
        }

        $maxIndex = 0;
        foreach (array_keys($existingPackages) as $k) {
            if (is_numeric($k)) {
                $maxIndex = max($maxIndex, (int) $k);
            }
        }
        $startIndex = $maxIndex + 1;

        $updates = [];
        foreach ($request->packages as $index => $pkg) {
            $coverUrl = null;
            if (isset($pkg['cover_image'])) {
                $path = $pkg['cover_image']->store('public/packages');
                $coverUrl = Storage::url($path);
            }

            $key = (string) ($startIndex + $index);
            $value = [
                'name'        => $pkg['name'],
                'description' => $pkg['description'],
                'price'       => (float) $pkg['price'],
                'cover_image' => $coverUrl,
            ];

            $updates[] = ['path' => 'packages.' . $key, 'value' => $value];
        }

       if (!empty($updates)) {
    $vendorRef->update($updates);

    // 🔹 تسجيل النشاط
    foreach ($updates as $upd) {
        $this->logActivity(
            "Added/Updated package: " . ($upd['value']['name'] ?? 'Unnamed'),
            'vendor_package',
            null,
            null,
            $vendorID,
            'inventory', // أي أيقونة مناسبة
            'primary'
        );
    }
}


        return redirect()->route('services')->with('success', 'Packages saved successfully!');
    }
}
