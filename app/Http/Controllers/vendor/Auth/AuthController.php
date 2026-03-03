<?php

namespace App\Http\Controllers\Vendor\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Kreait\Firebase\Factory;

class AuthController extends Controller
{
  
    protected $auth;
    protected $firestore;

    public function __construct()
    {
        $factory = (new Factory)
            ->withServiceAccount(storage_path('firebase/firebase.json'));
        $this->auth = $factory->createAuth();
        $this->firestore = $factory->createFirestore()->database();
    }
    public function show()
    {
        return view('vendor.auth.login');
    }

    /**
     * Handle login with Firebase ID token
     */


public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 1️⃣ Firebase Auth login
    $response = Http::post(
        'https://identitytoolkit.googleapis.com/v1/accounts:signInWithPassword?key='
        . config('services.firebase.api_key'),
        [
            'email' => $request->email,
            'password' => $request->password,
            'returnSecureToken' => true,
        ]
    );

    if ($response->failed()) {
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    $data = $response->json();
    $uid = $data['localId'];

    // 2️⃣ Firestore: get vendor document
    $factory = (new Factory)
        ->withServiceAccount(storage_path('firebase/firebase.json'));

    $firestore = $factory->createFirestore()->database();

    $vendorSnapshot = $firestore
        ->collection('Vendor')
        ->document($uid)
        ->snapshot();

    if (!$vendorSnapshot->exists()) {
        return back()->withErrors(['email' => 'Vendor profile not found']);
    }

    $vendor = $vendorSnapshot->data();

    // 3️⃣ Check Active flag
    $isActive = $vendor['Active'] ?? false;

    // 4️⃣ Save session
    session([
        'firebase_uid'   => $uid,
        'idToken'        => $data['idToken'],
        'email'          => $request->email,
        'Display Name'   => $vendor['Name'] ?? '',
        'vendor_active'  => $isActive,
        'vendor_data'    => $vendor, // optional
    ]);

    return redirect()->route('dashboard');
}



    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

      public function showForm()
    {
        return view('vendor.auth.register');
    }

    public function register(Request $request)
    {
        // 1️⃣ Validate input
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'field' => 'required|string',
            'national_id' => 'required|string',
            'national_id_pic_face' => 'image',
            'national_id_pic_back' => 'image',
            'profile_pic' => 'image',
            'mobile_num' => 'required|string',
        ]);

        // 2️⃣ Register user in Firebase Auth
        try {
            $user = $this->auth->createUser([
                'email' => $request->email,
                'password' => $request->password,
                'displayName' => $request->name,
            ]);
            $uid = $user->uid;
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['firebase' => $e->getMessage()]);
        }

        // 3️⃣ Upload images (local storage for now)
        // $nationalIdFace = $request->file('national_id_pic_face')->store('vendors', 'public');
        // $nationalIdBack = $request->file('national_id_pic_back')->store('vendors', 'public');
        // $profilePic = $request->file('profile_pic')->store('vendors', 'public');

        // 4️⃣ Prepare vendor document
        $vendorData = [
            'Active' => false,
            'Field' => $request->field,
            'Mobile_num' => $request->mobile_num,
            'Name' => $request->name,
            'National_ID' => $request->national_id,
            // 'National_ID_pic_back' => $nationalIdBack,
            // 'National_ID_pic_face' => $nationalIdFace,
            'Notes' => '',
            // 'Profile_Pic' => $profilePic,
            'email' => $request->email,
            'event' => [],      // map, initially empty
            'eventID' => '',
            'price' => '',
            'userID' => '',
            'location' => '',
            'packeges' => [],   // map, initially empty
            'review_stars' => '',
            'reviews' => '',
            'pass' => $request->password,  // store hashed if needed
            'social_media_links' => $request->social_media_links ?? '',
            'vendor_ID' => $uid,
        ];

        // 5️⃣ Save in Firestore under collection "Vendor" with UID as document ID
        $this->firestore->collection('Vendor')->document($uid)->set($vendorData);

        return redirect()->back()->with('success', 'Vendor registered successfully!');
    }
}
