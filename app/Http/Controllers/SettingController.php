<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class SettingController extends Controller
{
    public function index()
    {
        return view('settings.index');
    }

    public function updateProfile(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name'    => 'required|string|max:255',
                'email'   => 'required|email|unique:users,email,' . Auth::id(),
                'phone'   => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'avatar'  => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
                'avatar_base64' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            $user = Auth::user();
            $user->name    = $request->name;
            $user->email   = $request->email;
            $user->phone   = $request->phone;
            $user->address = $request->address;

            // Handle avatar dari file upload biasa
            if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }

                $path = $request->file('avatar')->store('avatars', 'public');
                $user->avatar = $path;
                
                Log::info('Avatar uploaded from file: ' . $path);
            }
            // Handle avatar dari base64 (kamera)
            elseif ($request->filled('avatar_base64')) {
                $base64Data = $request->input('avatar_base64');
                
                // Cek apakah benar-benar base64 image
                if (strpos($base64Data, 'data:image/') === 0) {
                    // Hapus avatar lama
                    if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                        Storage::disk('public')->delete($user->avatar);
                    }
                    
                    // Decode base64
                    $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Data));
                    
                    if ($imageData !== false) {
                        // Generate nama file unik
                        $fileName = 'avatars/' . Auth::id() . '_' . time() . '.jpg';
                        
                        // Simpan ke storage
                        Storage::disk('public')->put($fileName, $imageData);
                        
                        $user->avatar = $fileName;
                        
                        Log::info('Avatar uploaded from base64: ' . $fileName);
                    }
                }
            }

            $user->save();

            return back()->with('success', 'Profil berhasil diperbarui!');
            
        } catch (\Exception $e) {
            Log::error('Profile update error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password berhasil diperbarui!');
    }

    public function updateNotification(Request $request)
    {
        $user = Auth::user();

        $user->email_notification   = $request->has('email_notification');
        $user->order_notification   = $request->has('order_notification');
        $user->promo_notification   = $request->has('promo_notification');

        $user->save();

        return back()->with('success', 'Preferensi notifikasi berhasil disimpan!');
    }
}