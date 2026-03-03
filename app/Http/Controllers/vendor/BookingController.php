<?php

namespace App\Http\Controllers\Vendor;

use Illuminate\Http\Request;
use App\Services\FirebaseService;
use App\Http\Controllers\Controller;

class BookingController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function index()
    {
        $vendorId = (string) session('firebase_uid');

        $documents = $this->firebase->database()
            ->collection('bookedServices')
            ->where('providerId', '=', $vendorId)
            ->documents();

        $pending = [];
        $approved = [];

        foreach ($documents as $doc) {
            if (!$doc->exists()) {
                continue;
            }

            $data = array_merge(['id' => $doc->id()], $doc->data());

            if (($data['approvable_status'] ?? false) === true) {
                $approved[] = $data;
            } else {
                $pending[] = $data;
            }
        }

        return view('vendor.bookings', [
            'pendingBookings'  => $pending,
            'approvedBookings' => $approved,
        ]);
    }

    public function updateApproval(Request $request, $id)
    {
        $request->validate([
            'approvable_status' => 'required|boolean',
        ]);

        $vendorId = (string) session('firebase_uid');
        $vendorName = session('vendor_name') ?? 'Vendor';

        $docRef = $this->firebase->database()
            ->collection('bookedServices')
            ->document($id);

        $snapshot = $docRef->snapshot();

        if (!$snapshot->exists()) {
            return back()->with('error', 'Booking not found.');
        }

        $booking = $snapshot->data();

        if (($booking['providerId'] ?? null) !== $vendorId) {
            abort(403);
        }

        $docRef->update([
            ['path' => 'approvable_status', 'value' => (bool) $request->approvable_status],
        ]);

        $message = $request->approvable_status
            ? "Booking {$booking['serviceName']} approved by {$vendorName}"
            : "Booking {$booking['serviceName']} rejected by {$vendorName}";

        $this->logActivity(
            $message,
            $request->approvable_status ? 'booking_approved' : 'booking_rejected',
            null,
            $booking['userId'] ?? null,
            $vendorId,
            'storefront',
            $request->approvable_status ? 'green' : 'rose-deep'
        );

        return back()->with(
            'success',
            $request->approvable_status ? 'Booking approved.' : 'Booking rejected.'
        );
    }
}
