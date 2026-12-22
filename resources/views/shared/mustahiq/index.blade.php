@extends('shared.layouts.app')

@section('title', 'Data Mustahiq')

@section('content')
<div class="space-y-6 sm:space-y-8">

    {{-- Header Modul & Tombol Tambah --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ auth()->user()?->isAdminCabang() ? route('cabang.dashboard') : route('pusat.dashboard') }}" class="hover:text-emerald-700 transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-emerald-800 font-semibold">Data Mustahiq</span>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                Manajemen Data Mustahiq
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Kelola data penerima manfaat (mustahiq) beserta golongan dan penempatan asrama binaan.
            </p>
        </div>

        @if(auth()->user()?->can('create', \App\Models\Mustahiq::class))
        <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
            @can('export', \App\Models\Mustahiq::class)
            <a href="{{ route('mustahiq.export', request()->query()) }}"
               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white text-xs sm:text-sm font-semibold shadow-sm shadow-emerald-600/20 transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Unduh CSV (Excel)</span>
            </a>
            @endcan

            <a href="{{ route('mustahiq.create') }}"
               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 active:scale-95 text-white text-xs sm:text-sm font-semibold shadow-md shadow-orange-500/25 transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Data Mustahiq</span>
            </a>
        </div>
        @endif
    </div>

    {{-- Pesan Notifikasi Berhasil / Gagal --}}
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="flex-1 text-xs sm:text-sm font-medium">{{ session('success') }}</div>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="flex-1 text-xs sm:text-sm font-medium">{{ session('error') }}</div>
    </div>
    @endif

    {{-- Kartu Ringkasan Mustahiq --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Mustahiq</span>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</span>
                <span class="text-xs text-slate-500">Mustahiq</span>
            </div>
            <span class="text-[11px] text-slate-400 block mt-2">Seluruh mustahiq terdaftar</span>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 block mb-1">Mustahiq Aktif</span>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-emerald-700">{{ $stats['aktif'] }}</span>
                <span class="text-xs text-emerald-600 font-medium">Aktif</span>
            </div>
            <span class="text-[11px] text-emerald-600/80 block mt-2">Belum memiliki tanggal keluar</span>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-orange-200/70 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-orange-700 block mb-1">Sudah Keluar</span>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-orange-600">{{ $stats['keluar'] }}</span>
                <span class="text-xs text-slate-500">Mustahiq</span>
            </div>
            <span class="text-[11px] text-orange-600/80 block mt-2">Memiliki tanggal keluar</span>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-700 block mb-1">Sebaran Asrama</span>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-teal-700">{{ $stats['total_asrama'] }}</span>
                <span class="text-xs text-slate-500">Asrama</span>
            </div>
            <span class="text-[11px] text-teal-600/80 block mt-2">Asrama binaan terhubung</span>
        </div>
    </div>

    {{-- Panel Pencarian, Filter & Tabel --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">

        {{-- Formulir Filter & Pencarian --}}
        <div class="p-4 sm:p-5 border-b border-slate-100 bg-gradient-to-r from-emerald-50/30 via-white to-white">
            <form method="GET" action="{{ route('mustahiq.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-center">
                {{-- Pencarian Nomor Induk / Nama --}}
                <div class="sm:col-span-2 lg:col-span-4 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text"
                           name="cari"
                           value="{{ $cari }}"
                           placeholder="Cari nomor induk atau nama lengkap..."
                           class="w-full h-11 pl-10 pr-4 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/80 focus:bg-white text-slate-800 placeholder-slate-400 border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all">
                </div>

                {{-- Filter Asrama --}}
                <div class="lg:col-span-2">
                    <select name="asrama_id"
                            onchange="this.form.submit()"
                            class="w-full h-11 px-3.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/80 focus:bg-white text-slate-800 border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all cursor-pointer">
                        @if(!auth()->user()?->isAdminCabang())
                            <option value="">Semua Asrama</option>
                        @endif
                        @foreach($asramas as $asramaOption)
                            <option value="{{ $asramaOption->id }}" {{ (string) $asramaId === (string) $asramaOption->id ? 'selected' : '' }}>
                                {{ $asramaOption->nama_asrama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Jenis Kelamin --}}
                <div class="lg:col-span-2">
                    <select name="jenis_kelamin"
                            onchange="this.form.submit()"
                            class="w-full h-11 px-3.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/80 focus:bg-white text-slate-800 border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all cursor-pointer">
                        <option value="">Semua Jenis Kelamin</option>
                        <option value="L" {{ $jenisKelamin === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ $jenisKelamin === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                {{-- Filter Golongan Mustahiq --}}
                <div class="lg:col-span-2">
                    <select name="golongan"
                            onchange="this.form.submit()"
                            class="w-full h-11 px-3.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/80 focus:bg-white text-slate-800 border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all cursor-pointer">
                        <option value="">Semua Golongan</option>
                        @foreach($golonganOptions as $opt)
                            <option value="{{ $opt }}" {{ $golongan === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Status --}}
                <div class="lg:col-span-2">
                    <select name="status"
                            onchange="this.form.submit()"
                            class="w-full h-11 px-3.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/80 focus:bg-white text-slate-800 border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="keluar" {{ $status === 'keluar' ? 'selected' : '' }}>Sudah Keluar</option>
                    </select>
                </div>

                {{-- Tombol Aksi Filter --}}
                <div class="sm:col-span-2 lg:col-span-12 flex flex-wrap items-center justify-end gap-2">
                    <button type="submit"
                            class="flex-1 sm:flex-none h-10 inline-flex items-center justify-center gap-1.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-xs transition-colors shrink-0 cursor-pointer"
                            title="Terapkan Filter">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>Terapkan</span>
                    </button>

                    @if($cari !== '' || (!empty($asramaId) && !auth()->user()?->isAdminCabang()) || $jenisKelamin !== '' || $golongan !== '' || $status !== '')
                        <a href="{{ route('mustahiq.index') }}"
                           class="h-10 inline-flex items-center justify-center gap-1 px-3.5 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-700 border border-slate-200 text-xs sm:text-sm font-semibold transition-colors shrink-0"
                           title="Reset Filter">
                            <span>&times; Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Daftar Mustahiq --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm border-collapse min-w-[820px] lg:min-w-full">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/70 text-slate-500 text-[11px] font-bold uppercase tracking-wider">
                        <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Nomor Induk</th>
                        <th class="py-3.5 px-4 min-w-[170px]">Nama Lengkap</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Jenis Kelamin</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Usia</th>
                        <th class="py-3.5 px-4 min-w-[140px]">Asrama</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Golongan</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-4 sm:px-6 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($mustahiqs as $item)
                    <tr class="hover:bg-emerald-50/30 transition-colors">
                        {{-- Nomor Induk --}}
                        <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                            <span class="font-mono text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md inline-block">
                                {{ $item->nomor_induk }}
                            </span>
                        </td>

                        {{-- Nama Lengkap --}}
                        <td class="py-4 px-4">
                            <div class="font-semibold text-slate-900">{{ $item->nama_lengkap }}</div>
                        </td>

                        {{-- Jenis Kelamin --}}
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            @if($item->jenis_kelamin === 'L')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-semibold text-xs">
                                    Laki-laki
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-semibold text-xs">
                                    Perempuan
                                </span>
                            @endif
                        </td>

                        {{-- Usia --}}
                        <td class="py-4 px-4 text-center whitespace-nowrap font-medium text-slate-700">
                            {{ $item->usia }} th
                        </td>

                        {{-- Asrama --}}
                        <td class="py-4 px-4">
                            @if($item->asrama)
                                <div class="font-medium text-slate-800">{{ $item->asrama->nama_asrama }}</div>
                                <span class="text-[11px] text-slate-400 font-mono">{{ $item->asrama->kode_asrama }}</span>
                            @else
                                <span class="text-slate-400 italic">-</span>
                            @endif
                        </td>

                        {{-- Golongan --}}
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                {{ $item->golongan }}
                            </span>
                        </td>

                        {{-- Status (Berdasarkan Tanggal Keluar) --}}
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            @if($item->is_aktif)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    Sudah Keluar
                                </span>
                            @endif
                        </td>

                        {{-- Aksi (Detail & Edit) --}}
                        <td class="py-4 px-4 sm:px-6 text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-2">
                                <a href="{{ route('mustahiq.show', $item) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-200 transition-colors"
                                   title="Detail Mustahiq">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>Detail</span>
                                </a>

                                <a href="{{ route('mustahiq.edit', $item) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold text-emerald-700 hover:text-emerald-800 bg-white hover:bg-emerald-50 border border-emerald-200 transition-colors"
                                   title="Edit Mustahiq">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>Edit</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 px-6 text-center">
                            <div class="max-w-md mx-auto space-y-3">
                                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-800">Belum Ada Data Mustahiq</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    @if($cari !== '' || !empty($asramaId) || $jenisKelamin !== '' || $golongan !== '' || $status !== '')
                                        Tidak ditemukan data mustahiq yang cocok dengan filter atau kata kunci pencarian Anda.
                                    @else
                                        Silakan tambahkan data mustahiq baru melalui tombol di bawah ini.
                                    @endif
                                </p>
                                <div class="pt-2">
                                    @if($cari !== '' || !empty($asramaId) || $jenisKelamin !== '' || $golongan !== '' || $status !== '')
                                        <a href="{{ route('mustahiq.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                                            Reset Filter
                                        </a>
                                    @else
                                        <a href="{{ route('mustahiq.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold shadow-md shadow-orange-500/25 transition-all">
                                            Tambah Data Mustahiq
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($mustahiqs->hasPages())
            <div class="p-4 px-6 border-t border-slate-100 bg-slate-50/50">
                {{ $mustahiqs->links() }}
            </div>
        @else
            <div class="p-4 px-6 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <span>Menampilkan <strong>{{ $mustahiqs->count() }}</strong> dari <strong>{{ $stats['total'] }}</strong> mustahiq</span>
                <span class="text-emerald-700 font-medium">Modul Data Mustahiq — Monitoring Ansuh RH</span>
            </div>
        @endif
    </div>

</div>
@endsection
