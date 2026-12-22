@extends('shared.layouts.app')

@section('title', 'Detail Anak Asuh: ' . $anakAsuh->nama_lengkap)

@section('content')
<div class="max-w-5xl mx-auto space-y-6 sm:space-y-8">

    {{-- Header Halaman & Breadcrumb --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-emerald-700 transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('anak-asuh.index') }}" class="hover:text-emerald-700 transition-colors">Data Anak Asuh</a>
                <span>/</span>
                <span class="text-emerald-800 font-semibold">Detail Anak Asuh</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                    {{ $anakAsuh->nama_lengkap }}
                </h2>
                <span class="font-mono text-xs font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-md">
                    {{ $anakAsuh->nomor_induk }}
                </span>
                @if($anakAsuh->status_anak)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                        {{ $anakAsuh->status_anak }}
                    </span>
                @endif
                @if($anakAsuh->status_aktif)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> Aktif
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Nonaktif
                    </span>
                @endif
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Biodata lengkap, informasi keluarga, dan riwayat pembinaan anak asuh.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('anak-asuh.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </a>

            @can('update', $anakAsuh)
                <a href="{{ route('anak-asuh.edit', $anakAsuh) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-xs transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Edit Anak Asuh</span>
                </a>
            @endcan
        </div>
    </div>

    {{-- Identitas & Keluarga --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 bg-gradient-to-r from-emerald-50/40 via-white to-white">
            <h3 class="text-base font-bold text-slate-900">Identitas Pribadi &amp; Keluarga</h3>
            <p class="text-xs text-slate-500 mt-0.5">Terdaftar sejak {{ $anakAsuh->created_at ? $anakAsuh->created_at->format('d M Y') : '-' }}</p>
        </div>

        <div class="p-5 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-sm">
            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nomor Induk</span>
                <p class="mt-1 font-mono font-bold text-emerald-700">{{ $anakAsuh->nomor_induk }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</span>
                <p class="mt-1 font-semibold text-slate-900">{{ $anakAsuh->nama_lengkap }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Jenis Kelamin</span>
                <p class="mt-1 font-medium text-slate-800">{{ $anakAsuh->jenis_kelamin === 'L' ? 'Laki-laki (L)' : 'Perempuan (P)' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Tempat Lahir</span>
                <p class="mt-1 font-medium text-slate-800">{{ $anakAsuh->tempat_lahir ?: '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal Lahir</span>
                <p class="mt-1 font-medium text-slate-800">{{ $anakAsuh->tanggal_lahir ? $anakAsuh->tanggal_lahir->format('d/m/Y') : '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Anak</span>
                <p class="mt-1 font-semibold text-slate-900">{{ $anakAsuh->status_anak ?: '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Ayah</span>
                <p class="mt-1 font-medium text-slate-800">{{ $anakAsuh->nama_ayah ?: '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Ibu</span>
                <p class="mt-1 font-medium text-slate-800">{{ $anakAsuh->nama_ibu ?: '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Asrama Binaan</span>
                @if($anakAsuh->asrama)
                    <p class="mt-1 font-semibold text-emerald-700">
                        {{ $anakAsuh->asrama->nama_asrama }}
                        <span class="font-mono text-xs text-slate-500">({{ $anakAsuh->asrama->kode_asrama }})</span>
                    </p>
                @else
                    <p class="mt-1 text-slate-400 italic">-</p>
                @endif
            </div>

            <div class="sm:col-span-2 lg:col-span-3 pt-2 border-t border-slate-100">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Alamat Tempat Tinggal</span>
                <p class="mt-1.5 text-slate-700 leading-relaxed">{{ $anakAsuh->alamat ?: 'Alamat tempat tinggal belum diisi.' }}</p>
            </div>
        </div>
    </div>

    {{-- Pendidikan & Status Pembinaan --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">Pendidikan &amp; Riwayat Pembinaan</h3>
        </div>

        <div class="p-5 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 text-sm">
            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Jenjang Pendidikan</span>
                <p class="mt-1 font-bold text-slate-900">{{ $anakAsuh->jenjang_pendidikan }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelas</span>
                <p class="mt-1 font-medium text-slate-800">{{ $anakAsuh->kelas ?: '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal Masuk Asrama</span>
                <p class="mt-1 font-medium text-slate-800">{{ $anakAsuh->tanggal_masuk ? $anakAsuh->tanggal_masuk->format('d/m/Y') : '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Tahun Keluar</span>
                <p class="mt-1 font-mono font-semibold text-slate-900">{{ $anakAsuh->tahun_keluar ?: '-' }}</p>
            </div>

            <div class="sm:col-span-2 lg:col-span-4 pt-2 border-t border-slate-100">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Catatan Tambahan</span>
                <p class="mt-1.5 text-slate-700 leading-relaxed whitespace-pre-line">{{ $anakAsuh->catatan ?: '-' }}</p>
            </div>
        </div>
    </div>

</div>
@endsection
