<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Kreait\Firebase\Factory;

class TestVendorRegister extends Command
{
    protected $signature = 'firebase:test-vendor';
    protected $description = 'Test Firebase Vendor Registration';

    public function handle()
    {
        $factory = (new Factory)
            ->withServiceAccount(config('firebase.credentials'));

        $auth = $factory->createAuth();
        $firestore = $factory->createFirestore()->database();

        try {
            // 1️⃣ Create Firebase Auth user
            $user = $auth->createUser([
                'email' => 'testphoto@example.com',
                'password' => '12345678',
                'displayName' => 'Decoration test',
            ]);

            $uid = $user->uid;

            // 2️⃣ Vendor document data (matches YOUR structure)
            $vendorData = [
                'Active' => false,
                'Field' => 'Photographer',
                'Mobile_num' => '0123456789',
                'Name' => 'Test Photographer',
                'National_ID' => '1234567890',
                'National_ID_pic_back' => '',
                'National_ID_pic_face' => '',
                'Notes' => '',
                'Profile_Pic' => '',
                'email' => 'testphoto@example.com',

                'event' => [
                    'eventID' => '',
                    'price' => '',
                    'userID' => '',
                    'location' => '',
                ],

                'packeges' => [
                    'Name' => '',
                    'description' => '',
                    'pics' => '',
                    'price' => 0,
                ],

                'review_stars' => '',
                'reviews' => '',
                'pass' => '12345678',
                'social_media_links' => '',
                'vendor_ID' => $uid,
            ];

            // 3️⃣ Save vendor document
            $firestore
                ->collection('Vendor')
                ->document($uid)
                ->set($vendorData);

            $this->info('✅ Vendor created successfully!');
            $this->info('🆔 UID: ' . $uid);

        } catch (\Exception $e) {
            $this->error('❌ Error: ' . $e->getMessage());
        }
    }
}
