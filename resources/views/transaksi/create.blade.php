@extends('layouts.app')

@section('title', 'Transaksi Peminjaman')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow overflow-hidden">

        <div class="bg-blue-600 text-white px-6 py-4">
            <h4 class="text-lg font-semibold flex items-center gap-2">
                <i class="bi bi-plus-circle"></i>
                Form Peminjaman Buku
            </h4>
        </div>

        <div class="p-6">
            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf

                {{-- Pilih Anggota --}}
                <div class="mb-4">
                    <label for="anggota_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Pilih Anggota <span class="text-red-500">*</span>
                    </label>
                    <select name="anggota_id"
                            id="anggota_id"
                            class="w-full rounded-md text-sm shadow-sm @error('anggota_id') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror">
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($anggotas as $anggota)
                            <option value="{{ $anggota->id }}" {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                {{ $anggota->kode_anggota }} - {{ $anggota->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('anggota_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-400 text-xs mt-1">Hanya anggota dengan status Aktif yang dapat meminjam</p>
                </div>

                {{-- Pilih Buku --}}
                <div class="mb-4">
                    <label for="buku_id" class="block text-sm font-medium text-gray-700 mb-1">
                        Pilih Buku <span class="text-red-500">*</span>
                    </label>
                    <select name="buku_id"
                            id="buku_id"
                            class="w-full rounded-md text-sm shadow-sm @error('buku_id') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror">
                        <option value="">-- Pilih Buku --</option>
                        @foreach($bukus as $buku)
                            <option value="{{ $buku->id }}" {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                {{ $buku->judul }} - (Stok: {{ $buku->stok }})
                            </option>
                        @endforeach
                    </select>
                    @error('buku_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-400 text-xs mt-1">Hanya buku dengan stok tersedia yang dapat dipinjam</p>
                </div>

                {{-- Tanggal Pinjam --}}
                <div class="mb-4">
                    <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Pinjam <span class="text-red-500">*</span>
                    </label>
                    <input type="date"
                           name="tanggal_pinjam"
                           id="tanggal_pinjam"
                           class="w-full rounded-md text-sm shadow-sm @error('tanggal_pinjam') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                           value="{{ old('tanggal_pinjam', date('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}">
                    @error('tanggal_pinjam')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-gray-400 text-xs mt-1">Tanggal kembali otomatis 7 hari dari tanggal pinjam</p>
                </div>

                {{-- Keterangan --}}
                <div class="mb-4">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea name="keterangan"
                              id="keterangan"
                              rows="3"
                              class="w-full rounded-md text-sm shadow-sm @error('keterangan') border-red-500 focus:border-red-500 focus:ring-red-500 @else border-gray-300 focus:border-blue-500 focus:ring-blue-500 @enderror"
                              placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                    @error('keterangan')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Info Box --}}
                <div class="bg-sky-50 text-sky-800 text-sm rounded-md p-4 mb-6">
                    <p class="flex items-center gap-2 font-semibold mb-2">
                        <i class="bi bi-info-circle"></i>
                        Informasi Peminjaman:
                    </p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Durasi peminjaman: <strong>7 hari</strong></li>
                        <li>Denda keterlambatan: <strong>Rp 5.000/hari</strong></li>
                        <li>Stok buku akan berkurang otomatis setelah peminjaman</li>
                    </ul>
                </div>

                <hr class="border-gray-200 mb-6">

                {{-- Buttons --}}
                <div class="flex justify-between">
                    <a href="{{ route('transaksi.index') }}"
                       class="inline-flex items-center gap-1 px-4 py-2 bg-gray-500 text-white text-sm font-medium rounded-md hover:bg-gray-600">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-1 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                        <i class="bi bi-save"></i> Proses Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection