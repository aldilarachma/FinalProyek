@extends('layouts.app')
 
@section('title', 'Tambah Buku')
 
@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow overflow-hidden">

        <div class="bg-blue-600 text-white px-6 py-4">
            <h4 class="text-lg font-semibold flex items-center gap-2">
                <i class="bi bi-plus-circle"></i>
                Tambah Buku Baru
            </h4>
        </div>

        <div class="p-6">
            <form action="{{ route('buku.store') }}" method="POST">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 mb-4">
                    {{-- Kode Buku --}}
                    <div class="md:col-span-4">
                        <label for="kode_buku" class="block text-sm font-medium text-gray-700 mb-1">
                            Kode Buku <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="kode_buku" 
                               id="kode_buku" 
                               class="w-full rounded-md text-sm shadow-sm @error('kode_buku') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('kode_buku') }}"
                               placeholder="Contoh: BK-001">
                        @error('kode_buku')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Judul --}}
                    <div class="md:col-span-8">
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">
                            Judul Buku <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="judul" 
                               id="judul" 
                               class="w-full rounded-md text-sm shadow-sm @error('judul') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('judul') }}"
                               placeholder="Masukkan judul buku">
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    {{-- Kategori --}}
                    <div>
                        <label for="kategori" class="block text-sm font-medium text-gray-700 mb-1">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="kategori" 
                                id="kategori" 
                                class="w-full rounded-md text-sm shadow-sm @error('kategori') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Programming" {{ old('kategori') == 'Programming' ? 'selected' : '' }}>
                                Programming
                            </option>
                            <option value="Database" {{ old('kategori') == 'Database' ? 'selected' : '' }}>
                                Database
                            </option>
                            <option value="Web Design" {{ old('kategori') == 'Web Design' ? 'selected' : '' }}>
                                Web Design
                            </option>
                            <option value="Networking" {{ old('kategori') == 'Networking' ? 'selected' : '' }}>
                                Networking
                            </option>
                            <option value="Data Science" {{ old('kategori') == 'Data Science' ? 'selected' : '' }}>
                                Data Science
                            </option>
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Pengarang --}}
                    <div>
                        <label for="pengarang" class="block text-sm font-medium text-gray-700 mb-1">
                            Pengarang <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="pengarang" 
                               id="pengarang" 
                               class="w-full rounded-md text-sm shadow-sm @error('pengarang') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('pengarang') }}"
                               placeholder="Nama pengarang">
                        @error('pengarang')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Penerbit --}}
                    <div>
                        <label for="penerbit" class="block text-sm font-medium text-gray-700 mb-1">
                            Penerbit <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="penerbit" 
                               id="penerbit" 
                               class="w-full rounded-md text-sm shadow-sm @error('penerbit') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('penerbit') }}"
                               placeholder="Nama penerbit">
                        @error('penerbit')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-4">
                    {{-- Tahun Terbit --}}
                    <div>
                        <label for="tahun_terbit" class="block text-sm font-medium text-gray-700 mb-1">
                            Tahun Terbit <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="tahun_terbit" 
                               id="tahun_terbit" 
                               class="w-full rounded-md text-sm shadow-sm @error('tahun_terbit') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('tahun_terbit', date('Y')) }}"
                               min="1900"
                               max="{{ date('Y') }}">
                        @error('tahun_terbit')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- ISBN --}}
                    <div>
                        <label for="isbn" class="block text-sm font-medium text-gray-700 mb-1">
                            ISBN
                        </label>
                        <input type="text" 
                               name="isbn" 
                               id="isbn" 
                               class="w-full rounded-md text-sm shadow-sm @error('isbn') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('isbn') }}"
                               placeholder="978-xxx-xxx">
                        @error('isbn')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Bahasa --}}
                    <div>
                        <label for="bahasa" class="block text-sm font-medium text-gray-700 mb-1">
                            Bahasa <span class="text-red-500">*</span>
                        </label>
                        <select name="bahasa" 
                                id="bahasa" 
                                class="w-full rounded-md text-sm shadow-sm @error('bahasa') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror">
                            <option value="Indonesia" {{ old('bahasa', 'Indonesia') == 'Indonesia' ? 'selected' : '' }}>
                                Indonesia
                            </option>
                            <option value="Inggris" {{ old('bahasa') == 'Inggris' ? 'selected' : '' }}>
                                Inggris
                            </option>
                        </select>
                        @error('bahasa')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Harga --}}
                    <div>
                        <label for="harga" class="block text-sm font-medium text-gray-700 mb-1">
                            Harga <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="harga" 
                               id="harga" 
                               class="w-full rounded-md text-sm shadow-sm @error('harga') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('harga', 0) }}"
                               min="0"
                               step="1000">
                        @error('harga')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Stok --}}
                    <div>
                        <label for="stok" class="block text-sm font-medium text-gray-700 mb-1">
                            Stok <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="stok" 
                               id="stok" 
                               class="w-full rounded-md text-sm shadow-sm @error('stok') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                               value="{{ old('stok', 0) }}"
                               min="0">
                        @error('stok')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                {{-- Deskripsi --}}
                <div class="mb-4">
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" 
                              id="deskripsi" 
                              rows="4" 
                              class="w-full rounded-md text-sm shadow-sm @error('deskripsi') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                              placeholder="Deskripsi singkat tentang buku (opsional)">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <hr class="border-gray-200 mb-6">
                
                {{-- Buttons --}}
                <div class="flex justify-between">
                    <a href="{{ route('buku.index') }}" 
                       class="inline-flex items-center gap-1 px-4 py-2 bg-gray-500 text-white text-sm font-medium rounded-md hover:bg-gray-600">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center gap-1 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                        <i class="bi bi-save"></i> Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
 
@push('scripts')
<script>
    // Auto format harga dengan thousand separator
    document.getElementById('harga').addEventListener('blur', function() {
        let value = this.value.replace(/\D/g, '');
        this.value = value;
    });
</script>
@endpush