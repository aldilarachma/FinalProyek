@extends('layouts.app')
 
@section('title', $anggota->nama)
 
@section('content')

{{-- Breadcrumb --}}
<div class="mb-4">
    <nav class="flex text-sm text-gray-500" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 mx-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <a href="{{ route('anggota.index') }}" class="hover:text-blue-600">Anggota</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 mx-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-gray-700 font-medium">{{ $anggota->nama }}</span>
                </div>
            </li>
        </ol>
    </nav>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Kolom Kiri: Info Anggota --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-green-600 text-white px-6 py-4">
                <h4 class="text-lg font-semibold flex items-center gap-2">
                    <i class="bi bi-person"></i>
                    Detail Anggota
                </h4>
            </div>
            <div class="p-6">
                {{-- Avatar & Nama --}}
                <div class="text-center mb-6">
                    @if ($anggota->jenis_kelamin == 'Laki-laki')
                        <i class="bi bi-person-circle text-blue-500" style="font-size: 4rem;"></i>
                    @else
                        <i class="bi bi-person-circle text-pink-500" style="font-size: 4rem;"></i>
                    @endif
                    <h3 class="text-xl font-bold text-gray-800 mt-2">{{ $anggota->nama }}</h3>
                    @if ($anggota->status == 'Aktif')
                        <span class="inline-flex items-center gap-1 bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full mt-1 border border-green-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Anggota Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 bg-gray-100 text-gray-600 text-xs font-semibold px-3 py-1 rounded-full mt-1 border border-gray-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Nonaktif
                        </span>
                    @endif
                </div>
                
                {{-- Informasi Detail --}}
                <div class="space-y-3">
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-44 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-upc text-green-500"></i> Kode Anggota
                        </span>
                        <code class="text-sm bg-gray-100 px-2 py-0.5 rounded font-mono font-semibold text-gray-700">{{ $anggota->kode_anggota }}</code>
                    </div>
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-44 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-envelope text-green-500"></i> Email
                        </span>
                        <span class="text-sm text-gray-800">{{ $anggota->email }}</span>
                    </div>
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-44 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-telephone text-green-500"></i> Telepon
                        </span>
                        <span class="text-sm text-gray-800">{{ $anggota->telepon }}</span>
                    </div>
                    <div class="flex items-start border-b border-gray-100 pb-2">
                        <span class="w-44 text-sm font-semibold text-gray-600 flex items-center gap-2 shrink-0">
                            <i class="bi bi-geo-alt text-green-500"></i> Alamat
                        </span>
                        <span class="text-sm text-gray-800">{{ $anggota->alamat }}</span>
                    </div>
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-44 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-calendar text-green-500"></i> Tanggal Lahir
                        </span>
                        <span class="text-sm text-gray-800">{{ $anggota->tanggal_lahir->format('d F Y') }} ({{ $anggota->umur }} tahun)</span>
                    </div>
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-44 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-gender-ambiguous text-green-500"></i> Jenis Kelamin
                        </span>
                        <span class="text-sm text-gray-800">{{ $anggota->jenis_kelamin }}</span>
                    </div>
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-44 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-briefcase text-green-500"></i> Pekerjaan
                        </span>
                        <span class="text-sm text-gray-800">{{ $anggota->pekerjaan ?? '-' }}</span>
                    </div>
                    <div class="flex items-center">
                        <span class="w-44 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-calendar-check text-green-500"></i> Tanggal Daftar
                        </span>
                        <span class="text-sm text-gray-800">{{ $anggota->tanggal_daftar->format('d F Y') }} ({{ $anggota->lama_anggota }} hari)</span>
                    </div>
                </div>
                
                {{-- Timestamps --}}
                <hr class="border-gray-200 my-4">
                <div class="flex justify-between text-xs text-gray-400">
                    <span><i class="bi bi-clock"></i> Ditambahkan: {{ $anggota->created_at->format('d M Y H:i') }}</span>
                    <span><i class="bi bi-clock-history"></i> Terakhir Update: {{ $anggota->updated_at->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Kolom Kanan: Actions --}}
    <div class="space-y-4">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-600 text-white px-4 py-3">
                <h6 class="text-sm font-bold flex items-center gap-2">
                    <i class="bi bi-gear"></i> Aksi
                </h6>
            </div>
            <div class="p-4 space-y-2">
                <a href="{{ route('anggota.edit', $anggota->id) }}" 
                   class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-amber-500 text-white text-sm font-semibold rounded-lg hover:bg-amber-600 transition shadow-sm">
                    <i class="bi bi-pencil"></i> Edit Anggota
                </a>
                <a href="{{ route('anggota.index') }}" 
                   class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-lg transition shadow-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <hr class="border-gray-200">
                <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition shadow-sm">
                        <i class="bi bi-trash"></i> Hapus Anggota
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection