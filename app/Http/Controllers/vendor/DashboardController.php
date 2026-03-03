<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Services\FirebaseService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    protected $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function index()
    {
        $vendorID = session('firebase_uid');

        $vendorDoc = $this->firebase->database()
            ->collection('Vendor')
            ->document($vendorID)
            ->snapshot();

        $vendor = $vendorDoc->exists() ? $vendorDoc->data() : [];

        $documents = $this->firebase->database()
            ->collection('bookedServices')
            ->where('providerId', '=', $vendorID)
            ->documents();

        $vendorBookings = [];

        foreach ($documents as $doc) {
            if ($doc->exists()) {
                $vendorBookings[] = array_merge(
                    ['id' => $doc->id()],
                    $doc->data()
                );
            }
        }

        $calendarBookings = [];

        foreach ($vendorBookings as $booking) {
            if (empty($booking['eventDate'])) {
                continue;
            }

            try {
                $day = Carbon::parse($booking['eventDate'])->format('Y-m-d');
                $calendarBookings[$day][] = [
                    'serviceName'        => $booking['serviceName'] ?? 'Service',
                    'price'              => $booking['price'] ?? 0,
                    'approvable_status'  => $booking['approvable_status'] ?? false,
                    'payment_status'     => $booking['payment_status'] ?? false,
                    'userId'             => $booking['userId'] ?? null,
                ];
            } catch (\Exception $e) {
                Log::error('Error parsing eventDate', [
                    'error' => $e->getMessage(),
                    'booking' => $booking
                ]);
            }
        }

        $pendingInquiries = collect($vendorBookings)
            ->where('approvable_status', false)
            ->count();

        $confirmedBookings = collect($vendorBookings)
            ->where('approvable_status', true)
            ->count();

        $totalRevenue = collect($vendorBookings)
            ->where('payment_status', true)
            ->sum(fn ($b) => floatval($b['price'] ?? 0));

        $reviews = $vendor['reviews'] ?? [];
        $averageRating = count($reviews)
            ? round(collect($reviews)->avg('stars'), 1)
            : 0;

        return view('vendor.dashboard', [
            'vendor'             => $vendor,
            'pendingInquiries'   => $pendingInquiries,
            'confirmedBookings'  => $confirmedBookings,
            'totalRevenue'       => number_format($totalRevenue, 2),
            'averageRating'      => $averageRating,
            'calendarBookings'   => $calendarBookings,
        ]);
    }
}
