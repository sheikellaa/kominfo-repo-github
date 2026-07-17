<?php

namespace App\Http\Controllers;

use App\Models\ConnectedAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class ConnectedAccountController extends Controller
{
    /**
     * Redirect ke OAuth provider
     */
    public function redirect(string $provider)
    {
        $this->validateProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle callback dari OAuth provider
     */
    public function callback(string $provider)
    {
        $this->validateProvider($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();

            // Cek apakah akun sudah terhubung
            $existingAccount = ConnectedAccount::where('provider', $provider)
                ->where('provider_id', $socialUser->getId())
                ->first();

            if ($existingAccount) {
                return redirect()->route('dashboard')
                    ->with('error', 'Akun ini sudah terhubung sebelumnya.');
            }

            // Buat akun terhubung baru
            ConnectedAccount::create([
                'user_id' => Auth::id(),
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Unknown',
                'email' => $socialUser->getEmail(),
                'avatar' => $socialUser->getAvatar(),
                'token' => $socialUser->token,
                'refresh_token' => $socialUser->refreshToken,
                'expires_at' => $socialUser->expiresIn 
                    ? now()->addSeconds($socialUser->expiresIn) 
                    : null,
                'is_demo' => false,
            ]);

            return redirect()->route('dashboard')
                ->with('success', 'Akun berhasil ditambahkan!');

        } catch (\Exception $e) {
            return redirect()->route('dashboard')
                ->with('error', 'Gagal menambahkan akun: ' . $e->getMessage());
        }
    }

    /**
     * Hapus akun terhubung
     */
    public function destroy(ConnectedAccount $connectedAccount)
    {
        // Pastikan akun milik user yang login
        if ($connectedAccount->user_id !== Auth::id()) {
            return back()->with('error', 'Akses ditolak.');
        }

        // Cek minimal 1 akun tersisa
        $remainingAccounts = Auth::user()->connectedAccounts()
            ->where('id', '!=', $connectedAccount->id)
            ->count();

        if ($remainingAccounts === 0) {
            return back()->with('error', 'Tidak dapat menghapus akun terakhir.');
        }

        $connectedAccount->delete();

        return back()->with('success', 'Akun berhasil dihapus.');
    }

    /**
     * Validasi provider yang didukung
     */
    private function validateProvider(string $provider)
    {
        $supportedProviders = ['google', 'github'];

        if (!in_array($provider, $supportedProviders)) {
            abort(404, 'Provider tidak didukung.');
        }
    }
}