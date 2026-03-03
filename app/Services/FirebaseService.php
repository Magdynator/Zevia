<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Log;

class FirebaseService
{
    protected $auth;
    protected $database;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(storage_path('firebase/firebase.json'));

        $this->auth = $factory->createAuth();
        $this->database = $factory->createFirestore()->database();
    }

    public function verifyIdToken($idToken)
    {
        return $this->auth->verifyIdToken($idToken);
    }

    public function signInWithEmailAndPassword(string $email, string $password)
    {
        return $this->auth->signInWithEmailAndPassword($email, $password);
    }

    public function getCollectionData($collection)
    {
        $documents = $this->database->collection($collection)->documents();
        $result = [];

        foreach ($documents as $doc) {
            if ($doc->exists()) {
                $data = $doc->data();
                $data['id'] = $doc->id();
                $result[] = $data;
            }
        }

        return $result;
    }

    public function getBookedPlansByVendor($vendorId)
    {
        try {
            $vendorId = (string) $vendorId;
            
            $doc = $this->database->collection('booked_plan')
                ->document('booked_plan')
                ->snapshot();

            $pending = [];
            $approved = [];

            if ($doc->exists()) {
                $data = $doc->data();
                $allBookings = $data['booked_plan'] ?? $data['plans'] ?? [];
                
                foreach ($allBookings as $booking) {
                    if (isset($booking['vendor_id']) && 
                        $booking['vendor_id'] == $vendorId && 
                        (!isset($booking['isdeleted']) || $booking['isdeleted'] == false)) {
                        
                        if (isset($booking['approvble_status']) && $booking['approvble_status'] === true) {
                            $approved[] = $booking;
                        } else {
                            $pending[] = $booking;
                        }
                    }
                }
            }

            return [
                'pending' => $pending,
                'approved' => $approved,
            ];
            
        } catch (\Exception $e) {
            Log::error('Firebase Error: ' . $e->getMessage());
            
            return [
                'pending' => [],
                'approved' => [],
            ];
        }
    }

    public function database()
    {
        return $this->database;
    }
}
