@extends('layouts.app')
 
@section('title', 'Tambah Anggota')
 
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@endpush
 
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow overflow-hidden">

        <div class="bg-green-600 text-white px-6 py-4">
            <h4 class="text-lg font-semibold flex items-center gap-2">
                <i class="bi bi-person-plus"></i>
                Tambah Anggota Baru
            </h4>
        </div>

        <div class="p-6">
            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4">
                    {{-- Kode Anggota --}}
                    <div class="md:col-span-4">
                        <label for="kode_anggota" class="block text-sm font-medium text-gray-700 mb-1">
                            Kode Anggota <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="kode_anggota"
                               id="kode_anggota"
                               class="w-full rounded-md text-sm shadow-sm border-gray-300 bg-gray-100 focus:border-blue-500 focus:ring-blue-500 @error('kode_anggota') border-red-500 @enderror"
                               value="{{ old('kode_anggota', $kodeAnggota) }}"
                               readonly>
                        @error('kode_anggota')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-400 text-xs mt-1">Format: AGT-XXX</p>
                    </div>
                    
                    {{-- Nama --}}
                    <div class="md:col-span-8">
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="nama" 
                               id="nama" 
                               class="w-full rounded-md text-sm shadow-sm @error('nama') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('nama') }}"
                               placeholder="Nama lengkap anggota">
                        @error('nama')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               name="email" 
                               id="email" 
                               class="w-full rounded-md text-sm shadow-sm @error('email') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('email') }}"
                               placeholder="email@example.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Telepon --}}
                    <div>
                        <label for="telepon" class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="telepon" 
                               id="telepon" 
                               class="w-full rounded-md text-sm shadow-sm @error('telepon') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('telepon') }}"
                               placeholder="081234567890">
                        @error('telepon')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-gray-400 text-xs mt-1">Format: 08xxxxxxxxxx atau +628xxxxxxxxxx</p>
                    </div>
                </div>
                
                {{-- Alamat --}}
                <div class="mb-4">
                    <label for="alamat" class="block text-sm font-medium text-gray-700 mb-1">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea name="alamat" 
                              id="alamat" 
                              rows="3" 
                              class="w-full rounded-md text-sm shadow-sm @error('alamat') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                              placeholder="Alamat lengkap dengan kota dan kode pos">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    {{-- Tanggal Lahir --}}
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="tanggal_lahir" 
                               id="tanggal_lahir" 
                               class="w-full rounded-md text-sm shadow-sm @error('tanggal_lahir') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('tanggal_lahir') }}"
                               max="{{ date('Y-m-d') }}">
                        @error('tanggal_lahir')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Jenis Kelamin --}}
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <select name="jenis_kelamin" 
                                id="jenis_kelamin" 
                                class="w-full rounded-md text-sm shadow-sm @error('jenis_kelamin') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Pekerjaan --}}
                    <div>
                        <label for="pekerjaan" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan</label>
                        <input type="text" 
                               name="pekerjaan" 
                               id="pekerjaan" 
                               class="w-full rounded-md text-sm shadow-sm @error('pekerjaan') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('pekerjaan') }}"
                               placeholder="Contoh: Mahasiswa, Pegawai, dll">
                        @error('pekerjaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    {{-- Tanggal Daftar --}}
                    <div>
                        <label for="tanggal_daftar" class="block text-sm font-medium text-gray-700 mb-1">
                            Tanggal Pendaftaran <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               name="tanggal_daftar" 
                               id="tanggal_daftar" 
                               class="w-full rounded-md text-sm shadow-sm @error('tanggal_daftar') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('tanggal_daftar', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}">
                        @error('tanggal_daftar')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Status --}}
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="status" 
                                id="status" 
                                class="w-full rounded-md text-sm shadow-sm @error('status') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror">
                            <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <hr class="border-gray-200 mb-6">
                
                {{-- Buttons --}}
                <div class="flex justify-between">
                    <a href="{{ route('anggota.index') }}" 
                       class="inline-flex items-center gap-1 px-4 py-2 bg-gray-500 text-white text-sm font-medium rounded-md hover:bg-gray-600">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center gap-1 px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                        <i class="bi bi-save"></i> Simpan Anggota
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
 
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
    // Initialize Flatpickr untuk tanggal lahir
    flatpickr("#tanggal_lahir", {
        dateFormat: "Y-m-d",
        maxDate: "today",
        locale: "id",
        altInput: true,
        altFormat: "d F Y",
    });
    
    // Initialize Flatpickr untuk tanggal daftar
    flatpickr("#tanggal_daftar", {
        dateFormat: "Y-m-d",
        maxDate: "today",
        locale: "id",
        altInput: true,
        altFormat: "d F Y",
        defaultDate: "today",
    });
    
    // Auto format telepon (hapus karakter non-digit)
    document.getElementById('telepon').addEventListener('input', function() {
        let value = this.value.replace(/[^\d+]/g, '');
        this.value = value;
    });
</script>
@endpush