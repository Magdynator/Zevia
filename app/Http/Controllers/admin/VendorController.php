<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Kreait\Firebase\Factory;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    protected $firestore;

    public function __construct()
    {
        $this->firestore = (new Factory)
            ->withServiceAccount(base_path('storage/firebase/firebase.json'))
            ->createFirestore()
            ->database();
    }

    // قائمة الـ Vendors
    public function index()
    {
        $vendors = collect();

        $documents = $this->firestore->collection('Vendor')->documents();

        foreach ($documents as $doc) {
            if ($doc->exists()) {
                $data = $doc->data();

                $vendors->push([
                    'id' => $doc->id(),
                    'Name' => $data['Name'] ?? 'Unnamed Vendor',
                    'email' => $data['email'] ?? null,
                    'Field' => $data['Field'] ?? 'General',
                    'category_icon' => $data['category_icon'] ?? 'storefront',
                    'location' => $data['location'] ?? 'Unknown',
                    'status' => $data['Active'] === true ? 'Active' : 'Pending',
                    'verification_tier' => $data['verification_tier'] ?? 'Standard',
                    'image_url' => $data['image_url'] ?? null,
                ]);
            }
        }

        return view('admin.vendor-management', [
            'vendors' => $vendors
        ]);
    }

    // صفحة تفاصيل / تعديل Vendor
    public function show(string $id)
{
    $snapshot = $this->firestore
        ->collection('Vendor')
        ->document($id)
        ->snapshot();

    if (! $snapshot->exists()) {
        abort(404);
    }

    $vendorData = $snapshot->data();

    return view('admin.vendor.show', [
        'vendor' => array_merge(['id' => $snapshot->id()], $vendorData)
    ]);
}
 public function editStatus($vendorId)
    {
        $vendorRef = $this->firestore
            ->collection('Vendor')
            ->document($vendorId);

        $snapshot = $vendorRef->snapshot();

        if (!$snapshot->exists()) {
            abort(404);
        }

        $vendor = array_merge(
            ['id' => $vendorId],
            $snapshot->data()
        );

        return view('admin.edit-vendor', compact('vendor'));
    }

}
