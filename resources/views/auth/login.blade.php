<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Keilora</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    animation: {
                        'blob': 'blob 7s infinite',
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="font-sans antialiased">

    <!-- Animated Background -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-1/3 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-purple-50 via-white to-pink-50 opacity-90"></div>
    </div>

    <div class="relative min-h-screen flex items-center justify-center p-4">
        
        <!-- Main Container -->
        <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            
            <!-- Left Side - Branding -->
            <div class="hidden lg:block animate-fade-in">
                <div class="relative">
                    <!-- Logo -->
                    <div class="mb-8">
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-600 to-pink-600 rounded-2xl flex items-center justify-center shadow-lg transform hover:scale-110 transition duration-300">
                                <i class="fas fa-bolt text-white text-2xl"></i>
                            </div>
                            <span class="text-4xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                                Keilora
                            </span>
                        </div>
                    </div>

                    <!-- Main Heading -->
                    <h1 class="text-5xl font-bold text-gray-800 leading-tight mb-6">
                        Kelola bisnis Anda <br>
                        <span class="bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                            dengan lebih cerdas
                        </span>
                    </h1>

                    <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                        Pantau performa, analisis data, dan ambil keputusan tepat waktu - semua dalam satu dashboard terpadu yang modern.
                    </p>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-6">
                        <div class="glass-effect rounded-2xl p-4 hover:scale-105 transition duration-300">
                            <div class="text-3xl font-bold text-purple-600 mb-1">12K+</div>
                            <div class="text-sm text-gray-600">Pengguna Aktif</div>
                        </div>
                        <div class="glass-effect rounded-2xl p-4 hover:scale-105 transition duration-300">
                            <div class="text-3xl font-bold text-pink-600 mb-1">98%</div>
                            <div class="text-sm text-gray-600">Kepuasan</div>
                        </div>
                        <div class="glass-effect rounded-2xl p-4 hover:scale-105 transition duration-300">
                            <div class="text-3xl font-bold text-indigo-600 mb-1">24/7</div>
                            <div class="text-sm text-gray-600">Support</div>
                        </div>
                    </div>

                    <!-- Decorative Elements -->
                    <div class="mt-12 flex items-center gap-4">
                        <div class="flex -space-x-3">
                            <img src="https://i.pravatar.cc/100?img=1" class="w-10 h-10 rounded-full border-2 border-white" alt="User">
                            <img src="https://i.pravatar.cc/100?img=2" class="w-10 h-10 rounded-full border-2 border-white" alt="User">
                            <img src="https://i.pravatar.cc/100?img=3" class="w-10 h-10 rounded-full border-2 border-white" alt="User">
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-purple-100 flex items-center justify-center text-xs font-bold text-purple-600">+5k</div>
                        </div>
                        <div class="text-sm text-gray-600">
                            <div class="flex items-center gap-1">
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="font-semibold text-gray-800 ml-1">4.9/5</span>
                            </div>
                            <p class="text-xs text-gray-500">Dari 2000+ review</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="animate-slide-up">
                <div class="glass-card rounded-3xl shadow-2xl p-8 lg:p-10">
                    
                    <!-- Mobile Logo -->
                    <div class="lg:hidden flex items-center justify-center gap-2 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-600 to-pink-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-bolt text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                            Keilora
                        </span>
                    </div>

                    <!-- Header -->
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">Selamat datang</h2>
                        <p class="text-gray-500">Masuk ke akun Anda untuk melanjutkan</p>
                    </div>

                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center gap-2 animate-fade-in">
                            <i class="fas fa-check-circle"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-2 animate-fade-in">
                            <i class="fas fa-exclamation-circle"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    <!-- Login Form -->
                    <form action="{{ route('login') }}" method="POST" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400 group-focus-within:text-purple-600 transition"></i>
                                </div>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       value="{{ old('email') }}" 
                                       required
                                       placeholder="nama@email.com"
                                       class="block w-full pl-11 pr-4 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 transition-all @error('email') border-red-500 @enderror">
                            </div>
                            @error('email')
                                <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                                <a href="#" class="text-sm text-purple-600 hover:text-purple-700 font-medium hover:underline">Lupa password?</a>
                            </div>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400 group-focus-within:text-purple-600 transition"></i>
                                </div>
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       required
                                       placeholder="••••••••"
                                       class="block w-full pl-11 pr-12 py-3.5 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-purple-500 focus:ring-4 focus:ring-purple-500/10 transition-all">
                                <button type="button" 
                                        onclick="togglePassword()" 
                                        class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition">
                                    <i id="eye-icon" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center">
                            <input id="remember" 
                                   name="remember" 
                                   type="checkbox"
                                   class="h-4 w-4 text-purple-600 focus:ring-purple-500 border-gray-300 rounded-lg cursor-pointer">
                            <label for="remember" class="ml-2 block text-sm text-gray-600 cursor-pointer select-none">
                                Ingat saya selama 30 hari
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full py-3.5 px-4 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold rounded-xl shadow-lg shadow-purple-500/30 focus:outline-none focus:ring-4 focus:ring-purple-500/30 transition-all duration-300 transform hover:scale-[1.02] flex items-center justify-center gap-2">
                            <span>Masuk</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500 font-medium">atau lanjutkan dengan</span>
                        </div>
                    </div>

                    <!-- Social Login -->
                    <div class="grid grid-cols-2 gap-4">
                        <button onclick="openGoogleModal()" 
                                class="flex items-center justify-center gap-2 py-3 px-4 border-2 border-gray-200 rounded-xl hover:border-purple-300 hover:bg-purple-50 transition-all duration-300 group">
                            <svg class="w-5 h-5" viewBox="0 0 24 24">
                                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            <span class="text-sm font-semibold text-gray-700 group-hover:text-purple-600 transition">Google</span>
                        </button>
                        <a href="{{ route('auth.github') }}" 
                           class="flex items-center justify-center gap-2 py-3 px-4 border-2 border-gray-200 rounded-xl hover:border-gray-400 hover:bg-gray-50 transition-all duration-300 group">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                            </svg>
                            <span class="text-sm font-semibold text-gray-700 group-hover:text-gray-900 transition">GitHub</span>
                        </a>
                    </div>

                    <!-- Register Link -->
                    <p class="text-center text-sm text-gray-600 mt-6">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" 
                           class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 transition">
                            Daftar sekarang
                        </a>
                    </p>
                </div>

                <!-- Footer -->
                <p class="text-center text-xs text-gray-500 mt-6">
                    © 2026 Keilora. All rights reserved.
                </p>
            </div>
        </div>
    </div>

    <!-- Google Modal (Sama seperti sebelumnya) -->
    <div id="googleModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50 animate-fade-in">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md mx-4 overflow-hidden animate-slide-up">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Pilih Akun Google</h3>
                    <p class="text-sm text-gray-500">Pilih akun yang ingin digunakan untuk login</p>
                </div>
                <button onclick="closeGoogleModal()" class="text-gray-400 hover:text-gray-600 transition w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="max-h-96 overflow-y-auto py-2">
                <button onclick="selectGoogleAccount('Budi Santoso', 'budi.santoso@gmail.com')" 
                    class="w-full px-6 py-3 flex items-center gap-4 hover:bg-gray-50 transition group">
                    <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=4285F4&color=fff" 
                         alt="Budi Santoso" class="w-10 h-10 rounded-full">
                    <div class="flex-1 text-left">
                        <p class="font-semibold text-gray-900">Budi Santoso</p>
                        <p class="text-sm text-gray-500">budi.santoso@gmail.com</p>
                    </div>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Demo</span>
                </button>

                <button onclick="selectGoogleAccount('Siti Nurhaliza', 'siti.nur@gmail.com')" 
                    class="w-full px-6 py-3 flex items-center gap-4 hover:bg-gray-50 transition group">
                    <img src="https://ui-avatars.com/api/?name=Siti+Nurhaliza&background=EA4335&color=fff" 
                         alt="Siti Nurhaliza" class="w-10 h-10 rounded-full">
                    <div class="flex-1 text-left">
                        <p class="font-semibold text-gray-900">Siti Nurhaliza</p>
                        <p class="text-sm text-gray-500">siti.nur@gmail.com</p>
                    </div>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Demo</span>
                </button>

                <button onclick="selectGoogleAccount('Ahmad Rizki', 'ahmad.rizki@gmail.com')" 
                    class="w-full px-6 py-3 flex items-center gap-4 hover:bg-gray-50 transition group">
                    <img src="https://ui-avatars.com/api/?name=Ahmad+Rizki&background=34A853&color=fff" 
                         alt="Ahmad Rizki" class="w-10 h-10 rounded-full">
                    <div class="flex-1 text-left">
                        <p class="font-semibold text-gray-900">Ahmad Rizki</p>
                        <p class="text-sm text-gray-500">ahmad.rizki@gmail.com</p>
                    </div>
                    <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Demo</span>
                </button>

                <button onclick="selectGoogleAccount('Nashwa', 'nashwaa@gmail.com')" 
                    class="w-full px-6 py-3 flex items-center gap-4 hover:bg-gray-50 transition group">
                    <img src="https://ui-avatars.com/api/?name=Nashwa&background=FBBC05&color=fff" 
                         alt="Nashwa" class="w-10 h-10 rounded-full">
                    <div class="flex-1 text-left">
                        <p class="font-semibold text-gray-900">Nashwa</p>
                        <p class="text-sm text-gray-500">nashwaa@gmail.com</p>
                    </div>
                    <span class="text-xs bg-purple-100 text-purple-600 px-2 py-1 rounded-full">Akun Saya</span>
                </button>
            </div>

            <div class="border-t border-gray-200 p-4">
                <button onclick="closeGoogleModal()" 
                    class="w-full py-3 border-2 border-gray-200 rounded-xl text-gray-700 font-semibold hover:bg-gray-50 transition">
                    Batal
                </button>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 flex flex-col items-center gap-4 shadow-2xl">
            <div class="animate-spin rounded-full h-12 w-12 border-4 border-purple-200 border-t-purple-600"></div>
            <p class="text-gray-700 font-semibold">Sedang masuk...</p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        function openGoogleModal() {
            document.getElementById('googleModal').classList.remove('hidden');
            document.getElementById('googleModal').classList.add('flex');
        }

        function closeGoogleModal() {
            document.getElementById('googleModal').classList.add('hidden');
            document.getElementById('googleModal').classList.remove('flex');
        }

        function selectGoogleAccount(name, email) {
            closeGoogleModal();
            document.getElementById('loadingOverlay').classList.remove('hidden');
            document.getElementById('loadingOverlay').classList.add('flex');
            
            setTimeout(() => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/auth/google/callback';
                
                const nameInput = document.createElement('input');
                nameInput.type = 'hidden';
                nameInput.name = 'name';
                nameInput.value = name;
                
                const emailInput = document.createElement('input');
                emailInput.type = 'hidden';
                emailInput.name = 'email';
                emailInput.value = email;
                
                const tokenInput = document.createElement('input');
                tokenInput.type = 'hidden';
                tokenInput.name = '_token';
                tokenInput.value = '{{ csrf_token() }}';
                
                form.appendChild(nameInput);
                form.appendChild(emailInput);
                form.appendChild(tokenInput);
                document.body.appendChild(form);
                form.submit();
            }, 1500);
        }

        document.getElementById('googleModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeGoogleModal();
            }
        });
    </script>

</body>
</html>