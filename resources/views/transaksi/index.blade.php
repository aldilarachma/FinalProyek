@extends('layouts.app')

@section('title', 'Daftar Transaksi')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
        <i class="bi bi-arrow-left-right"></i>
        Daftar Transaksi Peminjaman
    </h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('transaksi.laporan') }}"
           class="inline-flex items-center gap-1 px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-700">
            <i class="bi bi-file-earmark-bar-graph"></i> Laporan
        </a>
        <a href="{{ route('transaksi.create') }}"
           class="inline-flex items-center gap-1 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
            <i class="bi bi-plus-circle"></i> Pinjam Buku
        </a>
    </div>
</div>

{{-- Statistik --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow border-l-4 border-blue-500 p-5">
        <p class="text-sm text-gray-500 mb-1">Total Transaksi</p>
        <p class="text-3xl font-bold text-gray-800">{{ $transaksis->count() }}</p>
    </div>

    <div class="bg-white rounded-lg shadow border-l-4 border-amber-500 p-5">
        <p class="text-sm text-gray-500 mb-1">Sedang Dipinjam</p>
        <p class="text-3xl font-bold text-gray-800">{{ $transaksis->where('status', 'Dipinjam')->count() }}</p>
    </div>

    <div class="bg-white rounded-lg shadow border-l-4 border-green-500 p-5">
        <p class="text-sm text-gray-500 mb-1">Sudah Dikembalikan</p>
        <p class="text-3xl font-bold text-gray-800">{{ $transaksis->where('status', 'Dikembalikan')->count() }}</p>
    </div>
</div>

{{-- Tabel Transaksi --}}
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">No</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Kode Transaksi</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Anggota</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Buku</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tanggal Pinjam</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tanggal Kembali</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transaksis as $transaksi)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-700">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3">
                            <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">{{ $transaksi->kode_transaksi }}</code>
                        </td>
                        <td class="px-4 py-3 text-gray-700">{{ $transaksi->anggota->nama }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $transaksi->buku->judul }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $transaksi->tanggal_kembali->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            @if($transaksi->status == 'Dipinjam')
                                @if(today()->gt($transaksi->tanggal_kembali))
                                    <span class="inline-block bg-red-100 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-red-200">
                                        Terlambat {{ $transaksi->tanggal_kembali->diffInDays(today()) }} hari
                                    </span>
                                @else
                                    <span class="inline-block bg-amber-100 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-amber-200">
                                        Dipinjam
                                    </span>
                                @endif
                            @else
                                <span class="inline-block bg-green-100 text-green-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-green-200">
                                    Dikembalikan
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('transaksi.show', $transaksi->id) }}"
                               title="Detail"
                               class="inline-flex items-center justify-center w-8 h-8 bg-sky-500 text-white rounded-md hover:bg-sky-600">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                            Belum ada transaksi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection