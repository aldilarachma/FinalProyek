@extends('layouts.app')

@section('title', 'Pencarian')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
        <i class="bi bi-search"></i>
        Hasil Pencarian: "{{ $keyword }}"
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Ditemukan {{ $results['buku']->count() + $results['anggota']->count() + $results['transaksi']->count() }} hasil
    </p>
</div>

{{-- Tab Navigation --}}
<div class="mb-6 border-b border-gray-200">
    <nav class="flex space-x-4" id="search-tabs">
        <button onclick="switchTab('buku')" id="tab-buku"
                class="tab-btn px-4 py-2.5 text-sm font-medium border-b-2 border-blue-600 text-blue-600 transition-colors">
            <i class="bi bi-book"></i> Buku
            <span class="ml-1 bg-blue-100 text-blue-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $results['buku']->count() }}</span>
        </button>
        <button onclick="switchTab('anggota')" id="tab-anggota"
                class="tab-btn px-4 py-2.5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition-colors">
            <i class="bi bi-people"></i> Anggota
            <span class="ml-1 bg-gray-100 text-gray-600 text-xs font-bold px-2 py-0.5 rounded-full">{{ $results['anggota']->count() }}</span>
        </button>
        <button onclick="switchTab('transaksi')" id="tab-transaksi"
                class="tab-btn px-4 py-2.5 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 transition-colors">
            <i class="bi bi-receipt"></i> Transaksi
            <span class="ml-1 bg-gray-100 text-gray-600 text-xs font-bold px-2 py-0.5 rounded-full">{{ $results['transaksi']->count() }}</span>
        </button>
    </nav>
</div>

{{-- Tab Content: Buku --}}
<div id="content-buku" class="tab-content">
    @forelse($results['buku'] as $buku)
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 mb-3 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="font-semibold text-gray-800">
                        {!! str_ireplace($keyword, '<mark class="bg-yellow-200 px-0.5 rounded">'.$keyword.'</mark>', e($buku->judul)) !!}
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="bi bi-person"></i> {!! str_ireplace($keyword, '<mark class="bg-yellow-200 px-0.5 rounded">'.$keyword.'</mark>', e($buku->pengarang)) !!}
                        &middot;
                        <i class="bi bi-building"></i> {{ $buku->penerbit }}
                        &middot;
                        <i class="bi bi-upc-scan"></i> {{ $buku->isbn ?? '-' }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    @if($buku->stok > 0)
                        <span class="bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded">Stok: {{ $buku->stok }}</span>
                    @else
                        <span class="bg-red-100 text-red-700 text-xs font-medium px-2 py-1 rounded">Habis</span>
                    @endif
                    <a href="{{ route('buku.show', $buku->id) }}"
                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-8 text-center">
            <i class="bi bi-search text-4xl text-gray-300"></i>
            <p class="text-gray-400 mt-2">Tidak ada buku yang cocok dengan "{{ $keyword }}"</p>
        </div>
    @endforelse
</div>

{{-- Tab Content: Anggota --}}
<div id="content-anggota" class="tab-content hidden">
    @forelse($results['anggota'] as $anggota)
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 mb-3 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="font-semibold text-gray-800">
                        {!! str_ireplace($keyword, '<mark class="bg-yellow-200 px-0.5 rounded">'.$keyword.'</mark>', e($anggota->nama)) !!}
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="bi bi-hash"></i> {!! str_ireplace($keyword, '<mark class="bg-yellow-200 px-0.5 rounded">'.$keyword.'</mark>', e($anggota->kode_anggota)) !!}
                        &middot;
                        <i class="bi bi-envelope"></i> {!! str_ireplace($keyword, '<mark class="bg-yellow-200 px-0.5 rounded">'.$keyword.'</mark>', e($anggota->email)) !!}
                        &middot;
                        <i class="bi bi-telephone"></i> {{ $anggota->telepon }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-medium px-2 py-1 rounded {{ $anggota->status == 'Aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ $anggota->status }}
                    </span>
                    <a href="{{ route('anggota.show', $anggota->id) }}"
                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-8 text-center">
            <i class="bi bi-search text-4xl text-gray-300"></i>
            <p class="text-gray-400 mt-2">Tidak ada anggota yang cocok dengan "{{ $keyword }}"</p>
        </div>
    @endforelse
</div>

{{-- Tab Content: Transaksi --}}
<div id="content-transaksi" class="tab-content hidden">
    @forelse($results['transaksi'] as $trx)
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-4 mb-3 hover:shadow-md transition-shadow">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="font-semibold text-gray-800">
                        <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">
                            {!! str_ireplace($keyword, '<mark class="bg-yellow-200 px-0.5 rounded">'.$keyword.'</mark>', e($trx->kode_transaksi)) !!}
                        </code>
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="bi bi-person"></i> {{ $trx->anggota->nama }}
                        &middot;
                        <i class="bi bi-book"></i> {{ $trx->buku->judul }}
                        &middot;
                        <i class="bi bi-calendar"></i> {{ $trx->tanggal_pinjam->format('d M Y') }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    @if($trx->status == 'Dipinjam')
                        <span class="bg-amber-100 text-amber-700 text-xs font-medium px-2 py-1 rounded">Dipinjam</span>
                    @else
                        <span class="bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded">Dikembalikan</span>
                    @endif
                    <a href="{{ route('transaksi.show', $trx->id) }}"
                       class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-md hover:bg-blue-700">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow-sm border border-gray-100 p-8 text-center">
            <i class="bi bi-search text-4xl text-gray-300"></i>
            <p class="text-gray-400 mt-2">Tidak ada transaksi yang cocok dengan "{{ $keyword }}"</p>
        </div>
    @endforelse
</div>

@push('scripts')
<script>
function switchTab(tab) {
    // Hide all content
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    // Reset all tabs
    document.querySelectorAll('.tab-btn').forEach(el => {
        el.classList.remove('border-blue-600', 'text-blue-600');
        el.classList.add('border-transparent', 'text-gray-500');
    });
    // Show selected content
    document.getElementById('content-' + tab).classList.remove('hidden');
    // Activate selected tab
    const activeTab = document.getElementById('tab-' + tab);
    activeTab.classList.add('border-blue-600', 'text-blue-600');
    activeTab.classList.remove('border-transparent', 'text-gray-500');
}
</script>
@endpush
@endsection
