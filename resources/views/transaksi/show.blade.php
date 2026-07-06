@extends('layouts.app')
 
@section('title', 'Detail Transaksi')
 
@section('content')
<div class="max-w-3xl mx-auto">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
 
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center">
            <h4 class="text-lg font-semibold flex items-center gap-2">
                <i class="bi bi-receipt"></i>
                Detail Transaksi {{ $transaksi->kode_transaksi }}
            </h4>
            @if($transaksi->status == 'Dipinjam')
                <span class="inline-block bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                    Dipinjam
                </span>
            @else
                <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                    Dikembalikan
                </span>
            @endif
        </div>
 
        <div class="p-6">
            <div class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center border-b border-gray-100 pb-3">
                    <span class="w-48 text-sm font-semibold text-gray-600">Kode Transaksi</span>
                    <span class="text-sm text-gray-800 font-mono bg-gray-100 px-2 py-0.5 rounded">{{ $transaksi->kode_transaksi }}</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center border-b border-gray-100 pb-3">
                    <span class="w-48 text-sm font-semibold text-gray-600">Anggota</span>
                    <span class="text-sm text-gray-800">
                        {{ $transaksi->anggota->nama }} 
                        <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded ml-1.5">{{ $transaksi->anggota->kode_anggota }}</code>
                    </span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center border-b border-gray-100 pb-3">
                    <span class="w-48 text-sm font-semibold text-gray-600">Buku</span>
                    <span class="text-sm text-gray-800 font-medium">{{ $transaksi->buku->judul }}</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center border-b border-gray-100 pb-3">
                    <span class="w-48 text-sm font-semibold text-gray-600">Tanggal Pinjam</span>
                    <span class="text-sm text-gray-800">{{ $transaksi->tanggal_pinjam->format('d M Y') }}</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center border-b border-gray-100 pb-3">
                    <span class="w-48 text-sm font-semibold text-gray-600">Tanggal Harus Kembali</span>
                    <span class="text-sm text-gray-800">{{ $transaksi->tanggal_kembali->format('d M Y') }}</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center border-b border-gray-100 pb-3">
                    <span class="w-48 text-sm font-semibold text-gray-600">Tanggal Dikembalikan</span>
                    <span class="text-sm text-gray-800">
                        @if($transaksi->tanggal_dikembalikan)
                            {{ $transaksi->tanggal_dikembalikan->format('d M Y') }}
                        @else
                            <span class="text-gray-400 italic">Belum dikembalikan</span>
                        @endif
                    </span>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-start pb-3">
                    <span class="w-48 text-sm font-semibold text-gray-600">Keterangan</span>
                    <span class="text-sm text-gray-800">{{ $transaksi->keterangan ?? '-' }}</span>
                </div>
            </div>
 
            {{-- Warning jika terlambat & belum dikembalikan --}}
            @if($transaksi->status == 'Dipinjam' && now()->gt($transaksi->tanggal_kembali))
                @php
                    $hariTerlambat = $transaksi->tanggal_kembali->diffInDays(now());
                    $estimasiDenda = $hariTerlambat * 5000;
                @endphp
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r" role="alert">
                    <p class="flex items-center gap-2 font-bold mb-1">
                        <i class="bi bi-exclamation-triangle"></i>
                        Terlambat {{ $hariTerlambat }} hari!
                    </p>
                    <p class="text-sm">Estimasi denda saat ini: <strong class="text-lg">Rp {{ number_format($estimasiDenda, 0, ',', '.') }}</strong></p>
                </div>
            @endif
 
            {{-- Info denda jika sudah dikembalikan --}}
            @if($transaksi->status == 'Dikembalikan')
                @php
                    $isDenda = $transaksi->denda > 0;
                    $bgColor = $isDenda ? 'bg-amber-50 border-amber-500 text-amber-800' : 'bg-green-50 border-green-500 text-green-800';
                @endphp
                <div class="{{ $bgColor }} border-l-4 p-4 mb-6 rounded-r" role="alert">
                    <p class="flex items-center gap-2 font-bold mb-1">
                        <i class="bi bi-cash-coin"></i>
                        Total Denda: Rp {{ number_format($transaksi->denda, 0, ',', '.') }}
                    </p>
                    <p class="text-sm">
                        @if($transaksi->denda > 0)
                            (dikembalikan terlambat)
                        @else
                            (dikembalikan tepat waktu)
                        @endif
                    </p>
                </div>
            @endif
 
            <hr class="border-gray-200 mb-6">
 
            <div class="flex justify-between items-center">
                <a href="{{ route('transaksi.index') }}" 
                   class="inline-flex items-center gap-1 px-4 py-2 bg-gray-500 text-white text-sm font-medium rounded-md hover:bg-gray-600">
                    <i class="bi bi-arrow-left"></i> Kembali ke List
                </a>
 
                @if($transaksi->status == 'Dipinjam')
                    <button type="button" id="btn-kembalikan"
                            class="inline-flex items-center gap-1 px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700">
                        <i class="bi bi-box-arrow-in-left"></i> Kembalikan Buku
                    </button>

                    <form id="form-kembalikan" action="{{ route('transaksi.kembalikan', $transaksi->id) }}" method="POST" class="hidden">
                        @csrf
                        @method('PUT')
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('btn-kembalikan')?.addEventListener('click', function() {
    Swal.fire({
        title: 'Konfirmasi Pengembalian',
        text: 'Apakah Anda yakin ingin mengembalikan buku ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="bi bi-check-lg"></i> Ya, Kembalikan!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-kembalikan').submit();
        }
    });
});
</script>
@endpush
@endsection