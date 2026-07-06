@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')

<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
            <i class="bi bi-people text-blue-600"></i>
            Daftar Anggota
        </h1>
        <p class="text-xs text-gray-500 mt-1">Kelola data seluruh anggota perpustakaan yang terdaftar.</p>
    </div>

    <div class="flex items-center gap-2 self-start sm:self-auto">
        <a href="{{ route('anggota.export') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-lg hover:bg-emerald-700 transition shadow-sm">
            <i class="bi bi-file-excel"></i> Export Excel
        </a>

        <a href="{{ route('anggota.create') }}"
           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Anggota
        </a>
    </div>
</div>

{{-- Statistik --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Anggota</p>
            <p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $totalAnggota }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center">
            <i class="bi bi-people-fill text-xl"></i>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Anggota Aktif</p>
            <p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $anggotaAktif }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <i class="bi bi-person-check-fill text-xl"></i>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Anggota Nonaktif</p>
            <p class="text-2xl font-extrabold text-gray-800 mt-1">{{ $anggotaNonaktif }}</p>
        </div>
        <div class="w-12 h-12 rounded-xl bg-gray-50 text-gray-500 flex items-center justify-center">
            <i class="bi bi-person-x-fill text-xl"></i>
        </div>
    </div>
</div>

{{-- Search & Filter --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <h5 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="bi bi-funnel text-blue-500"></i>
        Pencarian & Penyaringan
    </h5>

    <form action="{{ route('anggota.search') }}" method="GET">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-12 gap-4 items-end">

            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Cari Anggota</label>
                <input type="text"
                       name="keyword"
                       class="w-full rounded-lg border-gray-200 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 placeholder-gray-400"
                       placeholder="Cari nama, email, telepon...">
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full rounded-lg border-gray-200 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 text-gray-600">
                    <option value="">Semua</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-gray-200 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 text-gray-600">
                    <option value="">Semua</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-gray-500 uppercase mb-1">Pekerjaan</label>
                <select name="pekerjaan" class="w-full rounded-lg border-gray-200 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500 py-2 px-3 text-gray-600">
                    <option value="">Semua</option>
                    <option value="Mahasiswa">Mahasiswa</option>
                    <option value="Pegawai">Pegawai</option>
                    <option value="Wiraswasta">Wiraswasta</option>
                </select>
            </div>

            <div class="md:col-span-3 flex gap-2">
                <button type="submit"
                        class="flex-1 inline-flex justify-center items-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-sm">
                    <i class="bi bi-search"></i>
                    Cari
                </button>

                <a href="{{ route('anggota.index') }}"
                   class="flex-1 inline-flex justify-center items-center gap-1.5 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 text-sm font-semibold rounded-lg transition shadow-sm">
                    <i class="bi bi-x-circle"></i>
                    Reset
                </a>
            </div>

        </div>
    </form>
</div>

{{-- Tabel Anggota --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3.5 text-left font-bold text-gray-600">No</th>
                    <th class="px-4 py-3.5 text-left font-bold text-gray-600">Kode</th>
                    <th class="px-4 py-3.5 text-left font-bold text-gray-600">Nama</th>
                    <th class="px-4 py-3.5 text-left font-bold text-gray-600">Email</th>
                    <th class="px-4 py-3.5 text-left font-bold text-gray-600">Telepon</th>
                    <th class="px-4 py-3.5 text-left font-bold text-gray-600">Jenis Kelamin</th>
                    <th class="px-4 py-3.5 text-left font-bold text-gray-600">Status</th>
                    <th class="px-4 py-3.5 text-left font-bold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($anggotas as $anggota)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-4 py-3.5 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3.5">
                            <code class="text-xs bg-gray-100 px-2 py-0.5 rounded font-mono font-semibold text-gray-600">{{ $anggota->kode_anggota }}</code>
                        </td>
                        <td class="px-4 py-3.5 font-bold text-gray-800">{{ $anggota->nama }}</td>
                        <td class="px-4 py-3.5 text-gray-600">
                            <i class="bi bi-envelope text-gray-400 mr-1"></i>
                            {{ $anggota->email }}
                        </td>
                        <td class="px-4 py-3.5 text-gray-600">
                            <i class="bi bi-telephone text-gray-400 mr-1"></i>
                            {{ $anggota->telepon }}
                        </td>
                        <td class="px-4 py-3.5 text-gray-600">
                            @if ($anggota->jenis_kelamin == 'Laki-laki')
                                <span class="inline-flex items-center gap-1"><i class="bi bi-gender-male text-blue-500"></i> Laki-laki</span>
                            @else
                                <span class="inline-flex items-center gap-1"><i class="bi bi-gender-female text-red-500"></i> Perempuan</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            @if ($anggota->status == 'Aktif')
                                <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 border border-green-100 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                    <span class="w-1 h-1 rounded-full bg-green-500"></span> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 bg-gray-50 text-gray-600 border border-gray-200 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                    <span class="w-1 h-1 rounded-full bg-gray-400"></span> Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('anggota.show', $anggota->id) }}"
                                   title="Detail"
                                   class="inline-flex items-center justify-center w-8 h-8 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition shadow-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('anggota.edit', $anggota->id) }}"
                                   title="Edit"
                                   class="inline-flex items-center justify-center w-8 h-8 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition shadow-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            title="Hapus"
                                            onclick="return confirm('Yakin hapus anggota ini?')"
                                            class="inline-flex items-center justify-center w-8 h-8 bg-red-600 text-white rounded-lg hover:bg-red-700 transition shadow-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                            <div class="flex flex-col items-center justify-center">
                                <i class="bi bi-inbox text-3xl text-gray-300 mb-1"></i>
                                <span class="font-bold">Tidak ada data anggota</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection