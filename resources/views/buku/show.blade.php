@extends('layouts.app')
 
@section('title', $buku->judul)
 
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
                    <a href="{{ route('buku.index') }}" class="hover:text-blue-600">Buku</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 mx-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-gray-700 font-medium">{{ $buku->judul }}</span>
                </div>
            </li>
        </ol>
    </nav>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Kolom Kiri: Info Buku --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-blue-600 text-white px-6 py-4">
                <h4 class="text-lg font-semibold flex items-center gap-2">
                    <i class="bi bi-book"></i>
                    Detail Buku
                </h4>
            </div>
            <div class="p-6">
                {{-- Judul --}}
                <h2 class="text-2xl font-bold text-gray-800 mb-3">{{ $buku->judul }}</h2>
                
                {{-- Badge Kategori --}}
                <div class="mb-4">
                    @php
                        $kategoriColors = [
                            'Programming' => 'bg-blue-100 text-blue-700 border-blue-200',
                            'Database' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                            'Web Design' => 'bg-sky-100 text-sky-700 border-sky-200',
                            'Networking' => 'bg-amber-100 text-amber-700 border-amber-200',
                            'Data Science' => 'bg-purple-100 text-purple-700 border-purple-200',
                        ];
                        $badgeClass = $kategoriColors[$buku->kategori] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                    @endphp
                    <span class="inline-flex items-center gap-1 px-3 py-1 text-sm font-semibold rounded-full border {{ $badgeClass }}">
                        <i class="bi bi-tag"></i> {{ $buku->kategori }}
                    </span>
                </div>
                
                {{-- Informasi Detail --}}
                <div class="space-y-3">
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-40 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-upc text-blue-500"></i> Kode Buku
                        </span>
                        <span class="text-sm text-gray-800">{{ $buku->kode_buku }}</span>
                    </div>
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-40 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-person text-blue-500"></i> Pengarang
                        </span>
                        <span class="text-sm text-gray-800">{{ $buku->pengarang }}</span>
                    </div>
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-40 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-building text-blue-500"></i> Penerbit
                        </span>
                        <span class="text-sm text-gray-800">{{ $buku->penerbit }}</span>
                    </div>
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-40 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-calendar text-blue-500"></i> Tahun Terbit
                        </span>
                        <span class="text-sm text-gray-800">{{ $buku->tahun_terbit }}</span>
                    </div>
                    @if ($buku->isbn)
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-40 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-hash text-blue-500"></i> ISBN
                        </span>
                        <span class="text-sm text-gray-800">{{ $buku->isbn }}</span>
                    </div>
                    @endif
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-40 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-translate text-blue-500"></i> Bahasa
                        </span>
                        <span class="text-sm text-gray-800">{{ $buku->bahasa }}</span>
                    </div>
                    <div class="flex items-center border-b border-gray-100 pb-2">
                        <span class="w-40 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-cash text-blue-500"></i> Harga
                        </span>
                        <span class="text-lg font-bold text-green-600">{{ $buku->harga_format }}</span>
                    </div>
                    <div class="flex items-center">
                        <span class="w-40 text-sm font-semibold text-gray-600 flex items-center gap-2">
                            <i class="bi bi-boxes text-blue-500"></i> Stok
                        </span>
                        <span class="text-sm text-gray-800 flex items-center gap-2">
                            <strong>{{ $buku->stok }}</strong> buku
                            @if ($buku->stok > 0)
                                <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 text-xs font-semibold px-2.5 py-0.5 rounded-full border border-green-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-red-50 text-red-700 text-xs font-semibold px-2.5 py-0.5 rounded-full border border-red-100">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Habis
                                </span>
                            @endif
                        </span>
                    </div>
                </div>
                
                {{-- Deskripsi --}}
                @if ($buku->deskripsi)
                    <hr class="border-gray-200 my-4">
                    <h5 class="text-sm font-bold text-gray-700 flex items-center gap-2 mb-2">
                        <i class="bi bi-file-text text-blue-500"></i> Deskripsi
                    </h5>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $buku->deskripsi }}</p>
                @else
                    <hr class="border-gray-200 my-4">
                    <p class="text-sm text-gray-400 italic">
                        <i class="bi bi-info-circle"></i> Tidak ada deskripsi untuk buku ini
                    </p>
                @endif
                
                {{-- Timestamps --}}
                <hr class="border-gray-200 my-4">
                <div class="flex justify-between text-xs text-gray-400">
                    <span><i class="bi bi-clock"></i> Ditambahkan: {{ $buku->created_at->format('d M Y H:i') }}</span>
                    <span><i class="bi bi-clock-history"></i> Terakhir Update: {{ $buku->updated_at->format('d M Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Kolom Kanan: Actions & Info Tambahan --}}
    <div class="space-y-4">
        {{-- Card Actions --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-600 text-white px-4 py-3">
                <h6 class="text-sm font-bold flex items-center gap-2">
                    <i class="bi bi-gear"></i> Aksi
                </h6>
            </div>
            <div class="p-4 space-y-2">
                <a href="{{ route('buku.edit', $buku->id) }}" 
                   class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-amber-500 text-white text-sm font-semibold rounded-lg hover:bg-amber-600 transition shadow-sm">
                    <i class="bi bi-pencil"></i> Edit Buku
                </a>
                
                @if ($buku->stok > 0)
                    <a href="{{ route('transaksi.create', ['buku_id' => $buku->id]) }}" 
                       class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                        <i class="bi bi-cart-plus"></i> Pinjam Buku
                    </a>
                @else
                    <button class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-gray-400 text-white text-sm font-semibold rounded-lg cursor-not-allowed" disabled>
                        <i class="bi bi-x-circle"></i> Stok Habis
                    </button>
                @endif
                
                <a href="{{ route('buku.index') }}" 
                   class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-lg transition shadow-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                
                <hr class="border-gray-200">
                
                <form action="{{ route('buku.destroy', $buku->id) }}"
                      method="POST"
                      class="delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition shadow-sm btn-delete"
                            data-judul="{{ $buku->judul }}">
                        <i class="bi bi-trash"></i> Hapus Buku
                    </button>
                </form>
            </div>
        </div>
        
        {{-- Card Status Stok --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-sky-500 text-white px-4 py-3">
                <h6 class="text-sm font-bold flex items-center gap-2">
                    <i class="bi bi-info-circle"></i> Status Stok
                </h6>
            </div>
            <div class="p-4">
                @if ($buku->stok == 0)
                    <div class="bg-red-50 text-red-700 text-sm rounded-md p-3 border border-red-100">
                        <i class="bi bi-exclamation-triangle"></i>
                        <strong>Stok Habis!</strong><br />
                        Buku ini sedang tidak tersedia.
                    </div>
                @elseif ($buku->stok <= 5)
                    <div class="bg-amber-50 text-amber-700 text-sm rounded-md p-3 border border-amber-100">
                        <i class="bi bi-exclamation-circle"></i>
                        <strong>Stok Menipis!</strong><br />
                        Tersisa {{ $buku->stok }} buku.
                    </div>
                @else
                    <div class="bg-green-50 text-green-700 text-sm rounded-md p-3 border border-green-100">
                        <i class="bi bi-check-circle"></i>
                        <strong>Stok Aman!</strong><br />
                        Tersedia {{ $buku->stok }} buku.
                    </div>
                @endif
            </div>
        </div>
        
        {{-- Card Buku Serupa --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="bg-gray-800 text-white px-4 py-3">
                <h6 class="text-sm font-bold flex items-center gap-2">
                    <i class="bi bi-collection"></i> Buku Serupa
                </h6>
            </div>
            <div class="p-4">
                @php
                    $bukuSerupa = App\Models\Buku::where('kategori', $buku->kategori)
                                                  ->where('id', '!=', $buku->id)
                                                  ->take(3)
                                                  ->get();
                @endphp
                
                @forelse ($bukuSerupa as $item)
                    <div class="mb-3">
                        <a href="{{ route('buku.show', $item->id) }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 hover:underline">
                            {{ Str::limit($item->judul, 40) }}
                        </a>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $item->pengarang }}</p>
                    </div>
                    @if (!$loop->last)
                        <hr class="border-gray-100 mb-3">
                    @endif
                @empty
                    <p class="text-sm text-gray-400 italic">
                        <i class="bi bi-info-circle"></i>
                        Tidak ada buku serupa
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', function() {

        const form = this.closest('form');
        const judul = this.dataset.judul;

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                text: `Apakah Anda yakin ingin menghapus buku "${judul}"?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        } else {
            if (confirm(`Apakah Anda yakin ingin menghapus buku "${judul}"?`)) {
                form.submit();
            }
        }
    });
});
</script>
@endpush