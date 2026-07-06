@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

{{-- Header Section --}}
<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i class="bi bi-book text-blue-600"></i>
            Katalog Buku
        </h1>
        <p class="text-xs text-gray-500 mt-1">Kelola data dan koleksi buku perpustakaan Anda secara mudah.</p>
    </div>
    
    <div class="flex items-center gap-2 self-start sm:self-auto">
        <a href="{{ route('buku.export') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700 transition shadow-sm">
            <i class="bi bi-download"></i> Export CSV
        </a>

        <a href="{{ route('buku.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Buku
        </a>
    </div>
</div>

{{-- Statistik Cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Judul Buku</p>
            <p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $totalBuku }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <i class="bi bi-book-half text-xl"></i>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Buku Tersedia</p>
            <p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $bukuTersedia }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <i class="bi bi-check-circle-fill text-xl"></i>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Koleksi Habis</p>
            <p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $bukuHabis }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
            <i class="bi bi-exclamation-triangle-fill text-xl"></i>
        </div>
    </div>
</div>

{{-- Search & Filter Panel --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <h5 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="bi bi-funnel text-blue-500"></i>
        Pencarian & Penyaringan
    </h5>

    <form action="{{ route('buku.search') }}" method="GET">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-4">
            <div class="md:col-span-4">
                <input type="text"
                       name="keyword"
                       class="w-full rounded-lg border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2 px-3 placeholder-gray-400"
                       placeholder="Cari judul, pengarang, penerbit...">
            </div>

            <div class="md:col-span-2">
                <select name="kategori" class="w-full rounded-lg border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2 px-3 text-gray-600">
                    <option value="">Semua Kategori</option>
                    <option value="Programming">Programming</option>
                    <option value="Database">Database</option>
                    <option value="Web Design">Web Design</option>
                    <option value="Networking">Networking</option>
                    <option value="Data Science">Data Science</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="tahun" class="w-full rounded-lg border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2 px-3 text-gray-600">
                    <option value="">Semua Tahun</option>
                    @for($i = date('Y'); $i >= 2020; $i--)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="ketersediaan" class="w-full rounded-lg border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm py-2 px-3 text-gray-600">
                    <option value="">Semua Status</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="habis">Habis</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <button type="submit"
                        class="w-full inline-flex justify-center items-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                    <i class="bi bi-search"></i>
                    Cari
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Category Filters Quick Navigation --}}
<div class="flex flex-wrap gap-2 mb-8 items-center bg-gray-50/50 p-2 rounded-xl border border-gray-100">
    <span class="text-xs font-bold text-gray-500 px-3 uppercase tracking-wider">Kategori:</span>
    <a href="{{ route('buku.index') }}"
       class="px-3.5 py-1.5 text-xs font-semibold rounded-lg transition-all {{ !isset($kategori) ? 'bg-blue-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-100' }}">
        Semua
    </a>
    @foreach(['Programming', 'Database', 'Web Design', 'Networking', 'Data Science'] as $kat)
        <a href="{{ route('buku.kategori', $kat) }}"
           class="px-3.5 py-1.5 text-xs font-semibold rounded-lg transition-all {{ (isset($kategori) && $kategori == $kat) ? 'bg-blue-600 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-100' }}">
            {{ $kat }}
        </a>
    @endforeach
</div>

<form action="{{ route('buku.bulk-delete') }}" method="POST">
    @csrf

    {{-- Bulk Action Bar --}}
    <div class="flex justify-between items-center bg-white rounded-xl border border-gray-100 p-4 mb-6 shadow-sm">
        <div class="flex items-center gap-3">
            <label class="relative flex items-center cursor-pointer select-none">
                <input type="checkbox" id="select-all" class="sr-only peer">
                <div class="w-5 h-5 bg-gray-50 rounded-md border border-gray-200 flex items-center justify-center transition-all duration-200 peer-checked:bg-blue-600 peer-checked:border-blue-600 peer-checked:text-white text-transparent shadow-inner">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <span class="text-sm font-bold text-gray-700 select-none ml-2">Pilih Semua</span>
            </label>
        </div>

        <button type="submit"
                onclick="return confirm('Apakah Anda yakin ingin menghapus seluruh buku yang dipilih?')"
                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-red-600 text-white text-xs font-bold rounded-lg hover:bg-red-700 transition shadow-sm">
            <i class="bi bi-trash"></i>
            Hapus Terpilih
        </button>
    </div>

    {{-- Grid Daftar Buku --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($bukus as $buku)
            <div class="relative group book-card-wrapper rounded-xl border border-transparent transition-all duration-300">
                {{-- Custom Designed Circular Checkbox --}}
                <div class="absolute top-4 left-4 z-20">
                    <label class="relative flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="buku_ids[]" value="{{ $buku->id }}" class="sr-only peer book-checkbox">
                        <div class="w-6 h-6 bg-white/90 backdrop-blur rounded-full border border-gray-200 flex items-center justify-center shadow-md transition-all duration-200 peer-checked:bg-blue-600 peer-checked:border-blue-600 peer-checked:text-white text-transparent hover:scale-105 active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                    </label>
                </div>

                <x-buku-card :buku="$buku" :show-actions="true"></x-buku-card>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-blue-50/50 text-blue-700 text-sm rounded-xl p-8 border border-blue-100 flex flex-col items-center justify-center text-center">
                    <i class="bi bi-info-circle text-3xl mb-2 text-blue-500"></i>
                    <p class="font-bold">Tidak ada data buku</p>
                    <p class="text-xs text-gray-500 mt-1">Silakan tambahkan buku baru untuk memulai katalog perpustakaan.</p>
                </div>
            </div>
        @endforelse
    </div>

    @if ($bukus->count() > 0)
        <div class="text-center mt-8">
            <p class="text-sm text-gray-500">
                Menampilkan {{ $bukus->count() }} buku
                @isset($kategori)
                    dari kategori <strong>{{ $kategori }}</strong>
                @endisset
            </p>
        </div>
    @endif
</form>

@push('scripts')
<script>
// Select All handler with custom animation dispatch
document.getElementById('select-all').addEventListener('change', function() {
    document.querySelectorAll('.book-checkbox').forEach(cb => {
        cb.checked = this.checked;
        cb.dispatchEvent(new Event('change'));
    });
});

// Update card highlight border on checkbox state change
document.querySelectorAll('.book-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        const wrapper = this.closest('.book-card-wrapper');
        const card = wrapper.querySelector('.flex.flex-col.h-full');
        if (this.checked) {
            card.classList.add('ring-2', 'ring-blue-600', 'border-blue-600');
            card.classList.remove('border-gray-100');
        } else {
            card.classList.remove('ring-2', 'ring-blue-600', 'border-blue-600');
            card.classList.add('border-gray-100');
        }
    });
});
</script>
@endpush

@endsection