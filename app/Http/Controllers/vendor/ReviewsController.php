<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Kreait\Firebase\Factory;

class ReviewsController extends Controller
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
     * Vendor Reviews Dashboard
     */
 
    public function index()
    {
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
        $reviewsArray = $vendorData['reviews'] ?? [];

        if (!is_array($reviewsArray)) $reviewsArray = [];

        $reviews = [];
        $totalStars = 0;

        foreach ($reviewsArray as $r) {
            $stars = isset($r['stars']) ? floatval($r['stars']) : 0;

            // تقريب للـ 0.5
            $starsRounded = round($stars * 2) / 2;
            $fullStars = floor($starsRounded);
            $halfStar = ($starsRounded - $fullStars) == 0.5 ? 1 : 0;
            $emptyStars = 5 - $fullStars - $halfStar;

            $reviews[] = [
                'avatar'       => substr($r['name'] ?? 'C', 0, 2),
                'name'         => $r['name'] ?? 'Anonymous',
                'date'         => $r['date'] ?? 'N/A',
                'stars'        => $starsRounded,
                'fullStars'    => $fullStars,
                'halfStar'     => $halfStar,
                'emptyStars'   => $emptyStars,
                'title'        => $r['title'] ?? '',
                'message'      => $r['message'] ?? '',
                'reply'        => $r['reply'] ?? null,
            ];

            $totalStars += $starsRounded;
        }

        $reviewsCount = count($reviews);
        $overallRating = $reviewsCount > 0 ? round($totalStars / $reviewsCount, 1) : 0;

        return view('vendor.reviews', [
            'vendor'        => $vendorData,
            'reviews'       => $reviews,
            'overallRating' => $overallRating,
            'reviewsCount'  => $reviewsCount,
        ]);
    }

}
