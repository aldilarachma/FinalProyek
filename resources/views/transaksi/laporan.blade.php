@extends('layouts.app')
 
@section('title', 'Laporan Transaksi')
 
@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
        <i class="bi bi-file-earmark-text"></i> Laporan Transaksi
    </h1>
    <a href="{{ route('transaksi.laporan.pdf', request()->query()) }}" 
       class="inline-flex items-center gap-1 px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700">
        <i class="bi bi-file-earmark-pdf"></i> Export PDF
    </a>
</div>
 
{{-- Filter --}}
<div class="bg-white rounded-lg shadow p-5 mb-6">
    <form action="{{ route('transaksi.laporan') }}" method="GET">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                <input type="date" name="dari_tanggal" 
                       class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                       value="{{ request('dari_tanggal') }}">
            </div>
            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai_tanggal" 
                       class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                       value="{{ request('sampai_tanggal') }}">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="Semua" {{ request('status') == 'Semua' ? 'selected' : '' }}>Semua</option>
                    <option value="Dipinjam" {{ request('status') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="Dikembalikan" {{ request('status') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Anggota</label>
                <select name="anggota_id" class="w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Semua Anggota --</option>
                    @foreach($anggotas as $anggota)
                        <option value="{{ $anggota->id }}" {{ request('anggota_id') == $anggota->id ? 'selected' : '' }}>
                            {{ $anggota->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-1">
                <button type="submit" 
                        class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 shadow-sm">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>
    </form>
</div>
 
{{-- Ringkasan --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow border-l-4 border-blue-500 p-5">
        <p class="text-sm text-gray-500 mb-1">Total Transaksi</p>
        <p class="text-3xl font-bold text-gray-800">{{ $totalTransaksi }}</p>
    </div>
    <div class="bg-white rounded-lg shadow border-l-4 border-red-500 p-5">
        <p class="text-sm text-gray-500 mb-1">Total Denda</p>
        <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($totalDenda, 0, ',', '.') }}</p>
    </div>
</div>
 
{{-- Tabel --}}
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">No</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Kode</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Anggota</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Buku</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tgl Pinjam</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tgl Kembali</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Denda</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transaksis as $t)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-700">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3">
                        <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">{{ $t->kode_transaksi }}</code>
                    </td>
                    <td class="px-4 py-3 text-gray-700">{{ $t->anggota->nama }}</td>
                    <td class="px-4 py-3 text-gray-700">{{ $t->buku->judul }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $t->tanggal_pinjam->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $t->tanggal_kembali->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        @if($t->status == 'Dipinjam')
                            <span class="inline-block bg-amber-100 text-amber-700 text-xs font-medium px-2 py-1 rounded">
                                Dipinjam
                            </span>
                        @else
                            <span class="inline-block bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded">
                                Dikembalikan
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-700 font-medium">Rp {{ number_format($t->denda, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-400">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection