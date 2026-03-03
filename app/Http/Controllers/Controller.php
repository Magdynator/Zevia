<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Log;

abstract class Controller extends BaseController
{
    protected $firestore;

    public function __construct()
    {
        $this->firestore = (new Factory)
            ->withServiceAccount(storage_path('firebase/firebase.json'))
            ->createFirestore()
            ->database();
    }

    protected function logActivity(
        string $message,
        string $type,
        ?string $adminId = null,
        ?string $userId = null,
        ?string $vendorId = null,
        ?string $icon = null,
        ?string $color = null
    ) {
        if (!$this->firestore) {
            Log::error('Firestore not initialized. Cannot log activity.');
            return;
        }

        $this->firestore->collection('system_activity')
            ->add([
                'message'   => $message,
                'type'      => $type,
                'adminId'   => $adminId,
                'userId'    => $userId,
                'vendorId'  => $vendorId,
                'icon'      => $icon,
                'color'     => $color,
                'timestamp' => now()->toISOString(),
            ]);
    }
}
