@extends('layouts.app')
 
@section('title', 'Home')
 
@section('content')
<div class="text-center py-12 max-w-4xl mx-auto">
    <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl flex items-center justify-center gap-2 mb-4">
        <i class="bi bi-book-fill text-blue-600"></i>
        Selamat Datang di Sistem Perpustakaan
    </h1>
    <p class="text-xl text-gray-500 max-w-2xl mx-auto mb-10">
        Sistem manajemen perpustakaan modern menggunakan Laravel 12 dan Tailwind CSS.
    </p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Card Buku --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition p-6 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-blue-600 mb-4">
                <i class="bi bi-book text-3xl"></i>
            </div>
            <h5 class="text-lg font-bold text-gray-800 mb-2">Kelola Buku</h5>
            <p class="text-sm text-gray-500 mb-4">Manajemen koleksi buku perpustakaan secara lengkap.</p>
            <a href="{{ route('buku.index') }}" 
               class="inline-flex items-center gap-1 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                Lihat Buku <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        
        {{-- Card Anggota --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition p-6 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-50 text-green-600 mb-4">
                <i class="bi bi-people text-3xl"></i>
            </div>
            <h5 class="text-lg font-bold text-gray-800 mb-2">Kelola Anggota</h5>
            <p class="text-sm text-gray-500 mb-4">Manajemen data anggota perpustakaan yang terdaftar.</p>
            <a href="{{ route('anggota.index') }}" 
               class="inline-flex items-center gap-1 px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                Lihat Anggota <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        
        {{-- Card Transaksi --}}
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition p-6 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-purple-50 text-purple-600 mb-4">
                <i class="bi bi-arrow-left-right text-3xl"></i>
            </div>
            <h5 class="text-lg font-bold text-gray-800 mb-2">Transaksi</h5>
            <p class="text-sm text-gray-500 mb-4">Proses peminjaman dan pengembalian buku.</p>
            <a href="{{ route('transaksi.index') }}" 
               class="inline-flex items-center gap-1 px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-700">
                Transaksi <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
@endsection