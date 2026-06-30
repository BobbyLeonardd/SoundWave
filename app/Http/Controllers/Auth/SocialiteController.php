<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // cek user udah pernah daftar pake email ini atau belum
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // kalau belum ada, kita bikinin akun otomatis
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    // password asal aja karena loginnya kan pake google
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'customer',
                    'email_verified_at' => now(), // langsung anggap verified
                ]);
            } else {
                // kalau akunnya udah ada tapi belum link ke google_id, kita update
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->getId()
                    ]);
                }
            }

            // langsung loginin aja
            Auth::login($user);

            // lempar ke dashboard admin kalo dia admin
            if ($user->role == 'admin' || $user->role == 'super_admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');

        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Gagal login menggunakan Google. Silakan coba lagi.');
        }
    }
}
