@extends('layouts.app')

@section('title', 'Pengaturan')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/setting.css') }}">
@endpush

@section('content')
<div class="settings-container">
    <!-- Header -->
    <div class="settings-header">
        <h1 class="text-2xl font-bold text-gray-800">Pengaturan</h1>
        <p class="text-gray-500 text-sm mt-1">Kelola profil dan preferensi akun Anda</p>
    </div>

    <div class="settings-wrapper">
        <!-- Sidebar Tabs -->
        <div class="settings-sidebar">
            <button class="tab-btn active" onclick="switchTab('profile')">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span>Profil Saya</span>
            </button>
            
            <button class="tab-btn" onclick="switchTab('password')">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                <span>Ubah Password</span>
            </button>
            
            <button class="tab-btn" onclick="switchTab('notification')">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                </svg>
                <span>Notifikasi</span>
            </button>
        </div>

        <!-- Content Area -->
        <div class="settings-content">
            
            <!-- TAB: Profil Saya -->
            <div id="tab-profile" class="tab-content active">
                <div class="card">
                    <h2 class="card-title">Profil Saya</h2>
                    
                    <form id="profileForm" action="{{ route('settings.updateProfile') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Hidden input untuk base64 image -->
                        <input type="hidden" id="avatarBase64" name="avatar_base64">
                        
                        <!-- Avatar Section with Camera -->
                        <div class="avatar-section">
                            <div class="avatar-wrapper">
                                <div class="avatar-preview" id="avatarPreview">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" id="avatarImage">
                                    @else
                                        <div class="avatar-placeholder" id="avatarPlaceholder">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Camera & Upload Buttons -->
                                <div class="avatar-actions">
                                    <button type="button" class="avatar-btn camera-btn" onclick="openCamera()" title="Ambil Foto">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                    </button>
                                    <label class="avatar-btn upload-btn" title="Upload Foto">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <input type="file" id="fileInput" name="avatar" accept="image/*" hidden onchange="handleFileSelect(event)">
                                    </label>
                                </div>
                            </div>
                            
                            <!-- User Info Below Avatar -->
                            <div class="avatar-info">
                                <h3 class="user-name" id="displayName">{{ auth()->user()->name }}</h3>
                                <p class="user-email" id="displayEmail">{{ auth()->user()->email }}</p>
                            </div>
                            
                            <p class="text-xs text-gray-500 mt-3 text-center">JPG, GIF atau PNG. Maksimal 2MB</p>
                        </div>

                        <!-- Form Fields -->
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-input" value="{{ auth()->user()->name }}" required oninput="updateDisplayName(this.value)">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-input" value="{{ auth()->user()->email }}" required oninput="updateDisplayEmail(this.value)">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Telepon</label>
                                <input type="tel" name="phone" class="form-input" value="{{ auth()->user()->phone ?? '' }}" placeholder="08xxxxxxxxxx">
                            </div>
                            
                            <div class="form-group full-width">
                                <label class="form-label">Alamat</label>
                                <textarea name="address" class="form-input" rows="3" placeholder="Masukkan alamat lengkap...">{{ auth()->user()->address ?? '' }}</textarea>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" onclick="resetForm()">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TAB: Ubah Password -->
            <div id="tab-password" class="tab-content">
                <div class="card">
                    <h2 class="card-title">Ubah Password</h2>
                    
                    <form action="{{ route('settings.updatePassword') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <label class="form-label">Password Lama</label>
                            <div class="input-group">
                                <input type="password" id="currentPassword" name="current_password" class="form-input" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('currentPassword')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Password Baru</label>
                            <div class="input-group">
                                <input type="password" id="newPassword" name="new_password" class="form-input" required minlength="8">
                                <button type="button" class="toggle-password" onclick="togglePassword('newPassword')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="password" id="confirmPassword" name="new_password_confirmation" class="form-input" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" onclick="resetPasswordForm()">Batal</button>
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TAB: Notifikasi -->
            <div id="tab-notification" class="tab-content">
                <div class="card">
                    <h2 class="card-title">Notifikasi</h2>
                    
                    <form action="{{ route('settings.updateNotification') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="notification-list">
                            <div class="notification-item">
                                <div class="notification-info">
                                    <div class="notification-icon email">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4>Notifikasi Email</h4>
                                        <p>Terima notifikasi pesanan via email</p>
                                    </div>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="email_notification" {{ auth()->user()->email_notification ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="notification-item">
                                <div class="notification-info">
                                    <div class="notification-icon order">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4>Notifikasi Pesanan</h4>
                                        <p>Notifikasi saat ada pesanan baru</p>
                                    </div>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="order_notification" {{ auth()->user()->order_notification ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="notification-item">
                                <div class="notification-info">
                                    <div class="notification-icon promo">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4>Promo & Penawaran</h4>
                                        <p>Terima info promo dan diskon terbaru</p>
                                    </div>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="promo_notification" {{ auth()->user()->promo_notification ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-outline" onclick="resetNotificationForm()">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Preferensi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Camera Modal -->
<div id="cameraModal" class="modal hidden">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Ambil Foto Profil</h3>
            <button class="close-btn" onclick="closeCamera()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <div class="modal-body">
            <div class="camera-container">
                <video id="video" autoplay playsinline></video>
                <canvas id="canvas" class="hidden"></canvas>
            </div>
            
            <div class="camera-controls">
                <button type="button" class="btn-camera" onclick="capturePhoto()">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let stream = null;
let hasNewPhoto = false;

// Tab Switching
function switchTab(tabName) {
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    
    event.target.closest('.tab-btn').classList.add('active');
    document.getElementById('tab-' + tabName).classList.add('active');
}

// Camera Functions
function openCamera() {
    const modal = document.getElementById('cameraModal');
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    
    modal.classList.remove('hidden');
    canvas.classList.add('hidden');
    video.classList.remove('hidden');
    video.style.display = 'block';
    video.style.transform = 'scaleX(-1)'; // Mirror preview
    
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ 
            video: { 
                facingMode: 'user',
                width: { ideal: 1280 },
                height: { ideal: 720 }
            } 
        })
        .then(function(mediaStream) {
            stream = mediaStream;
            video.srcObject = stream;
            video.play();
        })
        .catch(function(err) {
            alert('Tidak dapat mengakses kamera: ' + err.message);
            console.error('Camera error:', err);
            closeCamera();
        });
    } else {
        alert('Browser Anda tidak mendukung akses kamera');
    }
}

function closeCamera() {
    const modal = document.getElementById('cameraModal');
    const video = document.getElementById('video');
    
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
    
    if (video.srcObject) {
        video.srcObject = null;
    }
    
    modal.classList.add('hidden');
    video.style.display = 'none';
}

function capturePhoto() {
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    
    // Set canvas size
    canvas.width = video.videoWidth || 640;
    canvas.height = video.videoHeight || 480;
    
    const ctx = canvas.getContext('2d');
    
    // FLIP horizontal agar hasil foto TIDAK mirror
    ctx.translate(canvas.width, 0);
    ctx.scale(-1, 1);
    
    // Draw video ke canvas
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    // Reset transform
    ctx.setTransform(1, 0, 0, 1, 0, 0);
    
    // Convert ke base64
    const base64Data = canvas.toDataURL('image/jpeg', 0.9);
    
    // Simpan ke hidden input
    document.getElementById('avatarBase64').value = base64Data;
    hasNewPhoto = true;
    
    // Update preview
    const avatarPreview = document.getElementById('avatarPreview');
    const avatarPlaceholder = document.getElementById('avatarPlaceholder');
    
    if (avatarPlaceholder) {
        avatarPlaceholder.remove();
    }
    
    avatarPreview.innerHTML = '<img src="' + base64Data + '" alt="Avatar" id="avatarImage">';
    
    // Update sidebar & header
    updateSidebarAvatar(base64Data);
    
    // Tutup modal
    closeCamera();
    
    showToast('Foto berhasil diambil! Klik "Simpan Perubahan" untuk menyimpan.', 'success');
}

function updateSidebarAvatar(imageUrl) {
    // Update avatar dengan ID sidebarAvatar
    const sidebarAvatar = document.getElementById('sidebarAvatar');
    if (sidebarAvatar) {
        sidebarAvatar.src = imageUrl;
    }
    
    // Update avatar dengan ID headerAvatar
    const headerAvatar = document.getElementById('headerAvatar');
    if (headerAvatar) {
        headerAvatar.src = imageUrl;
    }
    
    // Fallback: update semua img dengan ui-avatars
    const sidebarImgs = document.querySelectorAll('aside img[src*="ui-avatars"]');
    sidebarImgs.forEach(img => {
        img.src = imageUrl;
    });
    
    const headerImgs = document.querySelectorAll('header img[src*="ui-avatars"]');
    headerImgs.forEach(img => {
        img.src = imageUrl;
    });
}

// File Upload Handler
function handleFileSelect(event) {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 2 * 1024 * 1024) {
            showToast('Ukuran file maksimal 2MB!', 'error');
            event.target.value = '';
            return;
        }
        
        hasNewPhoto = true;
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const avatarPreview = document.getElementById('avatarPreview');
            const avatarPlaceholder = document.getElementById('avatarPlaceholder');
            
            if (avatarPlaceholder) {
                avatarPlaceholder.remove();
            }
            
            avatarPreview.innerHTML = '<img src="' + e.target.result + '" alt="Avatar" id="avatarImage">';
            
            updateSidebarAvatar(e.target.result);
            
            showToast('Foto berhasil diupload! Klik "Simpan Perubahan" untuk menyimpan.', 'success');
        };
        reader.readAsDataURL(file);
    }
}

// Update Display Name & Email (realtime)
function updateDisplayName(value) {
    const displayName = document.getElementById('displayName');
    if (displayName) {
        displayName.textContent = value || '{{ auth()->user()->name }}';
    }
    
    const sidebarName = document.querySelector('aside p.font-semibold');
    if (sidebarName) {
        sidebarName.textContent = value || '{{ auth()->user()->name }}';
    }
}

function updateDisplayEmail(value) {
    const displayEmail = document.getElementById('displayEmail');
    if (displayEmail) {
        displayEmail.textContent = value || '{{ auth()->user()->email }}';
    }
    
    const sidebarEmail = document.querySelector('aside p.text-xs.text-gray-500');
    if (sidebarEmail) {
        sidebarEmail.textContent = value || '{{ auth()->user()->email }}';
    }
}

// Password Toggle
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    field.type = field.type === 'password' ? 'text' : 'password';
}

// Form Reset
function resetForm() {
    location.reload();
}

function resetPasswordForm() {
    document.querySelector('#tab-password form').reset();
    showToast('Form direset', 'success');
}

function resetNotificationForm() {
    document.querySelector('#tab-notification form').reset();
    showToast('Form direset', 'success');
}

// Toast Notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);
    
    setTimeout(() => toast.classList.add('show'), 10);
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Auto show toast from session
@if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        showToast("{{ session('success') }}", 'success');
    });
@endif

@if($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        @foreach($errors->all() as $error)
            showToast("{{ $error }}", 'error');
        @endforeach
    });
@endif
</script>
@endpush