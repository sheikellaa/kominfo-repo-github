<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\ConnectedAccount;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user, true);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // ========================================
    // GITHUB OAUTH
    // ========================================
    public function redirectToGitHub()
    {
        return Socialite::driver('github')->redirect();
    }

    public function handleGitHubCallback()
    {
        try {
            $githubUser = Socialite::driver('github')->user();
        } catch (\Exception $e) {
            return redirect('/login')->withErrors('Gagal login dengan GitHub.');
        }

        $user = User::where('email', $githubUser->getEmail())->first();

        if ($user) {
            if (!$user->hasConnectedAccount('github')) {
                $user->connectedAccounts()->create([
                    'provider' => 'github',
                    'provider_id' => $githubUser->getId(),
                    'token' => $githubUser->token,
                    'refresh_token' => $githubUser->refreshToken,
                ]);
            }
            Auth::login($user, true);
        } else {
            $user = User::create([
                'name' => $githubUser->getName() ?? $githubUser->getNickname(),
                'email' => $githubUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
            ]);

            $user->connectedAccounts()->create([
                'provider' => 'github',
                'provider_id' => $githubUser->getId(),
                'token' => $githubUser->token,
                'refresh_token' => $githubUser->refreshToken,
            ]);

            Auth::login($user, true);
        }

        return redirect('/dashboard');
    }

    // ========================================
    // GOOGLE OAUTH (TAMBAHAN BARU)
    // ========================================
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect('/login')->withErrors('Gagal login dengan Google.');
        }

        $user = User::where('email', $googleUser->getEmail())->first();

        if ($user) {
            if (!$user->hasConnectedAccount('google')) {
                $user->connectedAccounts()->create([
                    'provider' => 'google',
                    'provider_id' => $googleUser->getId(),
                    'token' => $googleUser->token,
                    'refresh_token' => $googleUser->refreshToken,
                ]);
            }
            Auth::login($user, true);
        } else {
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
            ]);

            $user->connectedAccounts()->create([
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
                'token' => $googleUser->token,
                'refresh_token' => $googleUser->refreshToken,
            ]);

            Auth::login($user, true);
        }

        return redirect('/dashboard');
    }
}