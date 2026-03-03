<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Kreait\Firebase\Factory;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{

protected $firestore;

    public function __construct()
    {
        $this->firestore = (new Factory)
            ->withServiceAccount(base_path('storage/firebase/firebase.json'))
            ->createFirestore()
            ->database();
    }
  public function index()
{
    $users = [];
    $documents = $this->firestore->collection('user')->documents();

    foreach ($documents as $doc) {
        if (! $doc->exists()) continue;

        $d = $doc->data();
        $users[] = [
            'id'     => $doc->id(),

            'name'   => $d['name'] ?? 'N/A',
            'email'  => $d['email'] ?? 'N/A',
            'avatar' => $d['profile_pic'] ?? null,

            // ❗ مفيش wedding_date حقيقي
            'wedding_date' => 'N/A',

            // ❗ مفيش location واضح
            'location' => 'N/A',

            // ✅ verification الحقيقي الوحيد
            'verification' => !empty($d['National_Id'])
                ? 'Verified'
                : 'Unverified',
        ];
    }

    return view('admin.user-management', compact('users'));
}

public function show($id)
{
    $snapshot = $this->firestore
        ->collection('user')
        ->document($id)
        ->snapshot();

    abort_unless($snapshot->exists(), 404);

    $data = $snapshot->data();
    $data['id'] = $snapshot->id();
    $data['userId'] = $data['userId'] ?? $snapshot->id();

    return view('admin.user.show', [
        'user' => $data
    ]);
}



}
