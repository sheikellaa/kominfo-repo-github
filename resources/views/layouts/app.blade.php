<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Keilora - Dashboard')</title>
    
    <!-- Vite - Tailwind CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 untuk notifikasi yang lebih baik -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        .gradient-brand {
            background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .sidebar-gradient {
            background: linear-gradient(180deg, #faf5ff 0%, #fdf2f8 100%);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
        
        /* Smooth Transitions */
        .nav-link {
            transition: all 0.2s ease;
        }
        
        /* Mobile Menu Animation */
        .mobile-menu {
            transition: transform 0.3s ease-in-out;
        }
        
        /* ===== AVATAR BULAT SEMPURNA ===== */
        #sidebarAvatar,
        #headerAvatar {
            width: 40px !important;
            height: 40px !important;
            min-width: 40px !important;
            min-height: 40px !important;
            max-width: 40px !important;
            max-height: 40px !important;
            object-fit: cover !important;
            object-position: center center !important;
            border-radius: 50% !important;
            flex-shrink: 0;
        }
        
        /* ===== FLASH MESSAGE STYLES ===== */
        .flash-message {
            animation: slideIn 0.3s ease-out, fadeOut 0.3s ease-out 4.7s forwards;
        }
        
        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }
        
        /* ===== LOADING SPINNER ===== */
        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #8b5cf6;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* ===== BADGE COUNTER ANIMATION ===== */
        .badge-counter {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
    </style>
    
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">
        
        <!-- Mobile Menu Overlay -->
        <div id="mobileOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden" onclick="toggleMobileMenu()"></div>
        
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed md:static inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out flex flex-col">
            
            <!-- Logo -->
            <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-200">
                <div class="gradient-brand p-2.5 rounded-xl shadow-lg shadow-purple-500/30">
                    <i class="fas fa-bolt text-white text-lg"></i>
                </div>
                <span class="text-xl font-bold gradient-text">Keilora</span>
                <button class="md:hidden ml-auto text-gray-400 hover:text-gray-600" onclick="toggleMobileMenu()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">MENU UTAMA</p>
                
                <a href="{{ route('dashboard') }}" class="nav-link flex items-center gap-3 px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border-l-4 border-purple-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-medium">
                    <i class="fas fa-th-large w-5"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('analytics.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 {{ request()->routeIs('analytics.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border-l-4 border-purple-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-medium">
                    <i class="fas fa-chart-line w-5"></i>
                    <span>Analitik</span>
                </a>

                <a href="{{ route('customers.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 {{ request()->routeIs('customers.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border-l-4 border-purple-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-medium">
                    <i class="fas fa-users w-5"></i>
                    <span>Pelanggan</span>
                    @php $customerCount = \App\Models\User::where('role', 'customer')->count(); @endphp
                    @if($customerCount > 0)
                        <span class="ml-auto bg-gradient-to-r from-purple-500 to-pink-500 text-white text-xs font-bold px-2 py-1 rounded-full badge-counter">{{ $customerCount }}</span>
                    @endif
                </a>

                <a href="{{ route('products.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 {{ request()->routeIs('products.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border-l-4 border-purple-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-medium">
                    <i class="fas fa-box w-5"></i>
                    <span>Produk</span>
                </a>

                <a href="{{ route('orders.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 {{ request()->routeIs('orders.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border-l-4 border-purple-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-medium">
                    <i class="fas fa-shopping-bag w-5"></i>
                    <span>Pesanan</span>
                </a>

                <p class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mt-8 mb-3">LAINNYA</p>

                <a href="{{ route('settings.index') }}" class="nav-link flex items-center gap-3 px-4 py-3 {{ request()->routeIs('settings.*') ? 'bg-gradient-to-r from-purple-50 to-pink-50 text-purple-700 border-l-4 border-purple-600' : 'text-gray-600 hover:bg-gray-50' }} rounded-xl font-medium">
                    <i class="fas fa-cog w-5"></i>
                    <span>Pengaturan</span>
                </a>

                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar?');">
                    @csrf
                    <button type="submit" class="nav-link w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl font-medium transition-colors">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>

            <!-- User Profile -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center gap-3 px-3 py-3 rounded-xl hover:bg-gray-50 transition cursor-pointer" onclick="window.location.href='{{ route('settings.index') }}'">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" 
                             alt="{{ Auth::user()->name }}" 
                             id="sidebarAvatar"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=8b5cf6&color=fff'">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=8b5cf6&color=fff" 
                             alt="{{ Auth::user()->name }}" 
                             id="sidebarAvatar">
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- Top Header -->
            <header class="bg-white border-b border-gray-200 px-6 py-4 sticky top-0 z-30">
                <div class="flex items-center justify-between gap-4">
                    
                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-gray-600 hover:text-purple-600 transition" onclick="toggleMobileMenu()">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Search -->
                    <div class="flex-1 max-w-xl">
                        <form action="{{ route('dashboard') }}" method="GET" class="relative">
                            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="text" name="search" placeholder="Cari pesanan, pelanggan..." 
                                value="{{ request('search') }}"
                                class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:bg-white transition">
                        </form>
                    </div>

                    <!-- Right Side -->
                    <div class="flex items-center gap-3">
                        <!-- Notification -->
                        <button class="relative p-2.5 text-gray-400 hover:text-purple-600 hover:bg-purple-50 rounded-xl transition" onclick="showNotifications()">
                            <i class="fas fa-bell text-lg"></i>
                            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full ring-2 ring-white"></span>
                        </button>

                        <!-- User Avatar -->
                        <div class="flex items-center gap-3 pl-3 border-l border-gray-200">
                            @if(Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" 
                                     alt="{{ Auth::user()->name }}" 
                                     id="headerAvatar"
                                     onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=8b5cf6&color=fff'">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=8b5cf6&color=fff" 
                                     alt="{{ Auth::user()->name }}" 
                                     id="headerAvatar">
                            @endif
                            <div class="hidden lg:block">
                                <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">Administrator</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="flash-message fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-2 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="flash-message fixed top-4 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-2 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if(session('warning'))
                <div class="flash-message fixed top-4 right-4 z-50 bg-yellow-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ session('warning') }}</span>
                    <button onclick="this.parentElement.remove()" class="ml-2 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="flash-message fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-xl shadow-lg flex items-center gap-3">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <p class="font-semibold">Terjadi kesalahan:</p>
                        <ul class="text-sm mt-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button onclick="this.parentElement.remove()" class="ml-2 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
            
            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 px-6 py-3">
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <p>&copy; {{ date('Y') }} Keilora. All rights reserved.</p>
                    <p>v1.0.0</p>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Setup CSRF Token untuk semua AJAX request
        window.axios = window.axios || {};
        window.axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('mobileOverlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        
        // Close mobile menu when clicking on a link
        document.querySelectorAll('#sidebar a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 768) {
                    toggleMobileMenu();
                }
            });
        });
        
        // Notification Handler
        function showNotifications() {
            Swal.fire({
                title: 'Notifikasi',
                text: 'Belum ada notifikasi baru',
                icon: 'info',
                confirmButtonColor: '#8b5cf6',
                confirmButtonText: 'Tutup'
            });
        }
        
        // Auto-hide flash messages after 5 seconds
        setTimeout(() => {
            const flashMessages = document.querySelectorAll('.flash-message');
            flashMessages.forEach(msg => {
                msg.style.opacity = '0';
                msg.style.transform = 'translateY(-10px)';
                setTimeout(() => msg.remove(), 300);
            });
        }, 5000);
        
        // Confirm delete actions
        document.querySelectorAll('form[method="POST"][onsubmit]').forEach(form => {
            if (form.querySelector('input[name="_method"]')?.value === 'DELETE') {
                form.addEventListener('submit', function(e) {
                    if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                        e.preventDefault();
                    }
                });
            }
        });
        
        // Close sidebar when pressing Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !document.getElementById('sidebar').classList.contains('md:translate-x-0')) {
                toggleMobileMenu();
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>
