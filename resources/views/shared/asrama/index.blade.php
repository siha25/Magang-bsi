@extends('shared.layouts.app')

@section('title', 'Data Asrama')

@section('content')
<div class="space-y-6 sm:space-y-8">

    {{-- Header Modul & Tombol Tambah --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-emerald-700 transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-emerald-800 font-semibold">Data Asrama</span>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                Manajemen Data Asrama
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Kelola informasi seluruh asrama binaan Yayasan Rumah Harapan.
            </p>
        </div>

        @if(auth()->user()?->isAdminPusat())
        <div>
            <a href="{{ route('asrama.create') }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 active:scale-95 text-white text-xs sm:text-sm font-semibold shadow-md shadow-orange-500/25 transition-all">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Asrama Baru</span>
            </a>
        </div>
        @endif
    </div>

    {{-- Pesan Notifikasi Berhasil / Gagal (Flash Message) --}}
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="flex-1 text-xs sm:text-sm font-medium">
            {{ session('success') }}
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start gap-3 shadow-xs">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div class="flex-1 text-xs sm:text-sm font-medium">
            {{ session('error') }}
        </div>
    </div>
    @endif

    {{-- Kartu Statistik Ringkas Asrama --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        {{-- Total Asrama --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Asrama</span>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $stats['total'] }}</span>
                <span class="text-xs text-slate-500">Asrama</span>
            </div>
            <span class="text-[11px] text-slate-400 block mt-2">Seluruh asrama terdaftar</span>
        </div>

        {{-- Asrama Aktif --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 block mb-1">Asrama Aktif</span>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-emerald-700">{{ $stats['aktif'] }}</span>
                <span class="text-xs text-emerald-600 font-medium">Beroperasi</span>
            </div>
            <span class="text-[11px] text-emerald-600/80 block mt-2">Dapat menerima evaluasi</span>
        </div>

        {{-- Asrama Nonaktif --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-orange-200/70 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-orange-700 block mb-1">Nonaktif / Ditutup</span>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-orange-600">{{ $stats['nonaktif'] }}</span>
                <span class="text-xs text-slate-500">Asrama</span>
            </div>
            <span class="text-[11px] text-orange-600/80 block mt-2">Tidak aktif saat ini</span>
        </div>

        {{-- Total Wilayah --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-emerald-100/90 shadow-2xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-700 block mb-1">Sebaran Wilayah</span>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-teal-700">{{ $stats['total_wilayah'] }}</span>
                <span class="text-xs text-slate-500">Kota / Kab</span>
            </div>
            <span class="text-[11px] text-teal-600/80 block mt-2">Cakupan wilayah yayasan</span>
        </div>
    </div>

    {{-- Panel Pencarian, Filter & Tabel --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        
        {{-- Formulir Filter & Pencarian --}}
        <div class="p-5 sm:p-6 border-b border-slate-100 bg-gradient-to-r from-emerald-50/30 via-white to-white">
            <form method="GET" action="{{ route('asrama.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                
                {{-- Input Pencarian --}}
                <div class="sm:col-span-12 lg:col-span-5 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" 
                           name="cari" 
                           value="{{ $cari }}"
                           placeholder="Cari kode asrama, nama asrama, atau penanggung jawab..." 
                           class="w-full h-10 pl-10 pr-4 text-xs bg-slate-50 hover:bg-slate-100/80 focus:bg-white text-slate-800 placeholder-slate-400 border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all">
                </div>

                {{-- Filter Status --}}
                <div class="sm:col-span-4 lg:col-span-2">
                    <select name="status"
                            onchange="this.form.submit()"
                            class="w-full h-10 px-3 text-xs bg-slate-50 hover:bg-slate-100/80 focus:bg-white text-slate-800 border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                {{-- Filter Wilayah --}}
                <div class="sm:col-span-4 lg:col-span-3">
                    <select name="wilayah"
                            onchange="this.form.submit()"
                            class="w-full h-10 px-3 text-xs bg-slate-50 hover:bg-slate-100/80 focus:bg-white text-slate-800 border border-slate-200 focus:border-emerald-500 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 transition-all cursor-pointer">
                        <option value="">Semua Wilayah</option>
                        @foreach($wilayahOptions as $opt)
                            <option value="{{ $opt }}" {{ $wilayah === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Tombol Terapkan & Reset --}}
                <div class="sm:col-span-4 lg:col-span-2 flex items-center gap-2">
                    <button type="submit" 
                            class="flex-1 h-10 px-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors shadow-xs cursor-pointer">
                        Terapkan
                    </button>

                    @if($cari !== '' || $status !== '' || $wilayah !== '')
                        <a href="{{ route('asrama.index') }}" 
                           class="h-10 inline-flex items-center justify-center px-3 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-500 hover:text-rose-600 border border-slate-200 text-xs font-semibold transition-colors shrink-0"
                           title="Reset Filter">
                            &times;
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Daftar Asrama --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[820px] lg:min-w-full">
                <thead>
                    <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                        <th class="py-3.5 px-4 sm:px-6 whitespace-nowrap">Kode Asrama</th>
                        <th class="py-3.5 px-4 min-w-[160px]">Nama Asrama</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Wilayah</th>
                        <th class="py-3.5 px-4 min-w-[220px]">Alamat</th>
                        <th class="py-3.5 px-4 min-w-[150px]">Penanggung Jawab</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-4 sm:px-6 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($asramas as $asrama)
                    <tr class="hover:bg-emerald-50/30 transition-colors">

                        {{-- Kode Asrama --}}
                        <td class="py-4 px-4 sm:px-6 whitespace-nowrap">
                            <span class="font-mono text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md inline-block">
                                {{ $asrama->kode_asrama }}
                            </span>
                        </td>

                        {{-- Nama Asrama --}}
                        <td class="py-4 px-4">
                            <span class="font-bold text-slate-900 block text-sm">
                                {{ $asrama->nama_asrama }}
                            </span>
                        </td>

                        {{-- Wilayah --}}
                        <td class="py-4 px-4 whitespace-nowrap">
                            @if($asrama->wilayah)
                                <span class="font-medium text-slate-700">{{ $asrama->wilayah }}</span>
                            @else
                                <span class="text-slate-400 italic">Belum diatur</span>
                            @endif
                        </td>

                        {{-- Alamat --}}
                        <td class="py-4 px-4 text-slate-600">
                            @if($asrama->alamat)
                                <p class="line-clamp-2 leading-relaxed max-w-xs" title="{{ $asrama->alamat }}">{{ $asrama->alamat }}</p>
                            @else
                                <span class="text-slate-400 italic">-</span>
                            @endif
                        </td>

                        {{-- Penanggung Jawab --}}
                        <td class="py-4 px-4">
                            @if($asrama->penanggung_jawab)
                                <span class="font-semibold text-slate-800 block">{{ $asrama->penanggung_jawab }}</span>
                                @if($asrama->nomor_telepon)
                                    <span class="text-[11px] font-mono text-slate-400 block mt-0.5">{{ $asrama->nomor_telepon }}</span>
                                @endif
                            @else
                                <span class="text-slate-400 italic">Belum ditentukan</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            @if($asrama->status_aktif)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    Nonaktif
                                </span>
                            @endif
                        </td>

                        {{-- Aksi (Detail & Edit) --}}
                        <td class="py-4 px-4 sm:px-6 text-center whitespace-nowrap">
                            <div class="inline-flex items-center justify-center gap-2">
                                {{-- Tombol Detail --}}
                                <a href="{{ route('asrama.show', $asrama) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 hover:text-slate-900 bg-white hover:bg-slate-100 border border-slate-200 shadow-2xs transition-colors"
                                   title="Lihat Detail Asrama">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>Detail</span>
                                </a>

                                @if(auth()->user()?->isAdminPusat())
                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('asrama.edit', $asrama) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-700 hover:text-emerald-800 bg-white hover:bg-emerald-50 border border-emerald-200 shadow-2xs transition-colors"
                                       title="Edit Data Asrama">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 px-6 text-center">
                            <div class="max-w-md mx-auto space-y-3">
                                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-800">Belum Ada Data Asrama</h3>
                                <p class="text-xs text-slate-500 leading-relaxed">
                                    @if($cari !== '' || $status !== '' || $wilayah !== '')
                                        Tidak ditemukan asrama yang cocok dengan kriteria pencarian Anda. Silakan coba kata kunci lain atau reset filter.
                                    @else
                                        Database asrama masih kosong karena tidak menggunakan data dummy. Silakan tambah asrama baru melalui tombol di bawah.
                                    @endif
                                </p>
                                <div class="pt-2">
                                    @if($cari !== '' || $status !== '' || $wilayah !== '')
                                        <a href="{{ route('asrama.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors">
                                            Reset Filter
                                        </a>
                                    @elseif(auth()->user()?->isAdminPusat())
                                        <a href="{{ route('asrama.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs font-semibold shadow-md shadow-orange-500/25 transition-all">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Tambah Asrama Pertama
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

        {{-- Footer Tabel & Navigasi Pagination (> 30 asrama) --}}
        @if($asramas->hasPages())
        <div class="p-4 px-6 border-t border-slate-100 bg-slate-50/50">
            {{ $asramas->links() }}
        </div>
        @else
        <div class="p-4 px-6 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <span>Menampilkan <strong>{{ $asramas->count() }}</strong> dari <strong>{{ $stats['total'] }}</strong> asrama</span>
            <span class="text-emerald-700 font-medium">Sistem Mendukung Multi-asrama &gt; 30 Asrama</span>
        </div>
        @endif
    </div>

</div>
@endsection
