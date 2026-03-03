<?php

namespace App\Http\Controllers\admin\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Log;

class AdminAuthController extends Controller
{
    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function showLogin()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        try {
            $signIn = $this->firebase->signInWithEmailAndPassword(
                $request->email,
                $request->password
            );

            $uid = $signIn->firebaseUserId();

            /** 🔎 Verify admin exists in Firestore */
            $adminDoc = $this->firebase
                ->database()
                ->collection('admins')
                ->document($uid)
                ->snapshot();

            if (! $adminDoc->exists()) {
                throw new \Exception('Unauthorized admin');
            }

            /** ✅ Store admin session */
            session([
                'admin' => [
                    'uid'   => $uid,
                    'email' => $request->email,
                    'role'  => $adminDoc->data()['role'] ?? 'admin',
                ],
            ]);

            return redirect()->route('admin.dashboard');

        } catch (\Throwable $e) {

            Log::warning('Admin login failed', [
                'email' => $request->email,
                'error' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Invalid credentials or unauthorized access',
                ]);
        }
    }

    public function logout()
    {
        session()->forget('admin');

        return redirect()->route('admin.login');
    }

    
}
