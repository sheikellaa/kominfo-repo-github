@extends('layouts.app')

@section('title', 'Detail Pelanggan - Keilora')

@section('content')
<div class="mb-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Pelanggan</h1>
            <p class="text-gray-500 mt-1">Informasi lengkap pelanggan</p>
        </div>
        <a href="{{ route('customers.index') }}" class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-xl font-medium transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="bg-white rounded-2xl border border-gray-200 p-6">
        <div class="text-center">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=4285F4&color=fff&size=128" 
                 class="w-32 h-32 rounded-full mx-auto mb-4">
            <h2 class="text-xl font-bold text-gray-900">{{ $customer->name }}</h2>
            <p class="text-gray-500 mt-1">{{ $customer->email }}</p>
            <span class="inline-block mt-3 px-3 py-1 text-xs font-semibold text-purple-700 bg-purple-100 rounded-full">
                ID: #{{ $customer->id }}
            </span>
        </div>
        
        <div class="mt-6 pt-6 border-t border-gray-200 space-y-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Telepon</p>
                    <p class="text-sm font-medium text-gray-900">{{ $customer->phone ?? '-' }}</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Alamat</p>
                    <p class="text-sm font-medium text-gray-900">{{ $customer->address ?? '-' }}</p>
                </div>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Terdaftar Sejak</p>
                    <p class="text-sm font-medium text-gray-900">{{ $customer->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
        
        <div class="mt-6 flex gap-2">
            <a href="{{ route('customers.edit', $customer->id) }}" class="flex-1 px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl font-medium transition text-center">
                Edit
            </a>
            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl font-medium transition">
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Orders History -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Riwayat Pesanan</h3>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">#ORD-1284</p>
                        <p class="text-sm text-gray-500">Laptop ASUS ROG</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">Rp 18.500.000</p>
                    <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Selesai</span>
                </div>
            </div>

            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">#ORD-1275</p>
                        <p class="text-sm text-gray-500">iPhone 15 Pro</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">Rp 22.900.000</p>
                    <span class="px-3 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full">Dikirim</span>
                </div>
            </div>

            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">#ORD-1268</p>
                        <p class="text-sm text-gray-500">Headphone Sony</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold text-gray-900">Rp 3.200.000</p>
                    <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Selesai</span>
                </div>
            </div>
        </div>

        <!-- Stats Summary -->
        <div class="mt-6 pt-6 border-t border-gray-200 grid grid-cols-3 gap-4">
            <div class="text-center">
                <p class="text-2xl font-bold text-gray-900">6</p>
                <p class="text-sm text-gray-500">Total Pesanan</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-gray-900">Rp 45 Jt</p>
                <p class="text-sm text-gray-500">Total Belanja</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-gray-900">4</p>
                <p class="text-sm text-gray-500">Selesai</p>
            </div>
        </div>
    </div>
</div>
@endsection