@props(['buku', 'showActions' => true])

@php
    $kategoriColors = [
        'Programming' => [
            'bg' => 'from-blue-500 to-indigo-600',
            'badge' => 'bg-blue-50 text-blue-700 border-blue-100',
            'icon' => 'bi-code-slash'
        ],
        'Database' => [
            'bg' => 'from-emerald-500 to-teal-600',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
            'icon' => 'bi-database'
        ],
        'Web Design' => [
            'bg' => 'from-sky-400 to-blue-500',
            'badge' => 'bg-sky-50 text-sky-700 border-sky-100',
            'icon' => 'bi-palette'
        ],
        'Networking' => [
            'bg' => 'from-amber-500 to-orange-600',
            'badge' => 'bg-amber-50 text-amber-700 border-amber-100',
            'icon' => 'bi-router'
        ],
        'Data Science' => [
            'bg' => 'from-purple-500 to-violet-600',
            'badge' => 'bg-purple-50 text-purple-700 border-purple-100',
            'icon' => 'bi-graph-up-arrow'
        ],
    ];

    $style = $kategoriColors[$buku->kategori] ?? [
        'bg' => 'from-gray-500 to-slate-600',
        'badge' => 'bg-gray-50 text-gray-700 border-gray-100',
        'icon' => 'bi-book'
    ];
@endphp

<div class="flex flex-col h-full bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:-translate-y-1 transition-all duration-300">
    {{-- Card Header: Cover Simulation with Gradient matching category --}}
    <div class="relative bg-gradient-to-br {{ $style['bg'] }} h-32 flex items-center justify-center p-6 text-white overflow-hidden">
        {{-- Decorative circles in background --}}
        <div class="absolute -right-6 -bottom-6 w-24 h-24 bg-white/10 rounded-full blur-xl"></div>
        <div class="absolute -left-6 -top-6 w-20 h-20 bg-white/10 rounded-full blur-xl"></div>
        
        <div class="flex flex-col items-center z-10">
            <i class="bi {{ $style['icon'] }} text-4xl mb-1 filter drop-shadow"></i>
            <span class="text-xs uppercase tracking-wider font-semibold opacity-90">{{ $buku->kode_buku }}</span>
        </div>
    </div>

    {{-- Card Body --}}
    <div class="flex-1 p-5 flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start mb-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $style['badge'] }}">
                    {{ $buku->kategori }}
                </span>
                
                @if($buku->stok > 0)
                    <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 border border-green-100 text-xs font-medium px-2 py-0.5 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                        Tersedia
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 bg-red-50 text-red-700 border border-red-100 text-xs font-medium px-2 py-0.5 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                        Habis
                    </span>
                @endif
            </div>

            <h5 class="text-base font-bold text-gray-800 line-clamp-2 hover:line-clamp-none transition-all duration-200 mb-1" title="{{ $buku->judul }}">
                {{ $buku->judul }}
            </h5>

            <p class="text-xs text-gray-500 flex items-center gap-1 mb-4">
                <i class="bi bi-person text-gray-400"></i>
                <span class="truncate">{{ $buku->pengarang }}</span>
            </p>
        </div>

        <div class="border-t border-gray-50 pt-3 mt-2 grid grid-cols-2 gap-4">
            <div>
                <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Harga</p>
                <p class="text-sm font-bold text-gray-800">{{ $buku->harga_format }}</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] uppercase tracking-wider text-gray-400 font-semibold mb-0.5">Stok</p>
                <p class="text-sm font-bold text-gray-800">{{ $buku->stok }} <span class="text-xs font-normal text-gray-500">Buku</span></p>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    @if($showActions)
        <div class="bg-gray-50 border-t border-gray-100 p-3.5 flex flex-col gap-2">
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('buku.show', $buku->id) }}"
                   class="inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-500 text-white text-xs font-semibold rounded-lg hover:bg-sky-600 transition-colors shadow-sm animate-none">
                    <i class="bi bi-eye"></i> Detail
                </a>

                <a href="{{ route('buku.edit', $buku->id) }}"
                   class="inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-amber-500 text-white text-xs font-semibold rounded-lg hover:bg-amber-600 transition-colors shadow-sm">
                    <i class="bi bi-pencil"></i> Edit
                </a>
            </div>

            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus buku &quot;{{ $buku->judul }}&quot;?')"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-red-600 text-white text-xs font-semibold rounded-lg hover:bg-red-700 transition-colors shadow-sm">
                    <i class="bi bi-trash"></i> Hapus Buku
                </button>
            </form>
        </div>
    @endif
</div>