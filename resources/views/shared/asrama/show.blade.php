@extends('shared.layouts.app')

@section('title', 'Detail Asrama: ' . $asrama->nama_asrama)

@section('content')
<div class="max-w-5xl mx-auto space-y-6 sm:space-y-8">

    {{-- Header Halaman & Breadcrumb --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('dashboard') }}" class="hover:text-emerald-700 transition-colors">Dashboard</a>
                <span>/</span>
                <a href="{{ route('asrama.index') }}" class="hover:text-emerald-700 transition-colors">Data Asrama</a>
                <span>/</span>
                <span class="text-emerald-800 font-semibold">Detail Asrama</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                    {{ $asrama->nama_asrama }}
                </h2>
                <span class="font-mono text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-md">
                    {{ $asrama->kode_asrama }}
                </span>
                @if($asrama->status_aktif)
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
                Informasi lengkap profil asrama cabang Yayasan Rumah Harapan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('asrama.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </a>

            @if(auth()->user()?->isAdminPusat())
                <a href="{{ route('asrama.edit', $asrama) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold shadow-xs transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Edit Asrama</span>
                </a>
            @endif
        </div>
    </div>

    {{-- Pesan Notifikasi --}}
    @if(session('success'))
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-medium">
        {{ session('error') }}
    </div>
    @endif

    {{-- Kartu Detail Profil Asrama --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 bg-gradient-to-r from-emerald-50/40 via-white to-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="text-base font-bold text-slate-900">Profil &amp; Kontak Asrama</h3>
                <p class="text-xs text-slate-500 mt-0.5">Terdaftar sejak {{ $asrama->created_at ? $asrama->created_at->format('d M Y') : '-' }}</p>
            </div>
            @if(auth()->user()?->isAdminPusat())
                <form method="POST" action="{{ route('asrama.toggle-status', $asrama) }}"
                      onsubmit="return confirm('Ubah status operasional asrama {{ addslashes($asrama->nama_asrama) }} menjadi {{ $asrama->status_aktif ? 'NONAKTIF' : 'AKTIF' }}?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold border transition-colors cursor-pointer {{ $asrama->status_aktif ? 'border-orange-200 bg-orange-50 text-orange-700 hover:bg-orange-100' : 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                        <span>{{ $asrama->status_aktif ? 'Nonaktifkan Asrama' : 'Aktifkan Asrama' }}</span>
                    </button>
                </form>
            @endif
        </div>

        <div class="p-5 sm:p-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-sm">
            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Kode Asrama</span>
                <p class="mt-1 font-mono font-bold text-emerald-700">{{ $asrama->kode_asrama }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nama Asrama</span>
                <p class="mt-1 font-semibold text-slate-900">{{ $asrama->nama_asrama }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Wilayah / Kota</span>
                <p class="mt-1 font-medium text-slate-800">{{ $asrama->wilayah ?: '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Penanggung Jawab</span>
                <p class="mt-1 font-semibold text-slate-900">{{ $asrama->penanggung_jawab ?: '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Nomor Telepon</span>
                <p class="mt-1 font-mono text-slate-800">{{ $asrama->nomor_telepon ?: '-' }}</p>
            </div>

            <div>
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Jumlah Anak Asuh Terdaftar</span>
                <p class="mt-1 font-bold text-slate-900">{{ $asrama->anak_asuh_count ?? $asrama->anakAsuh->count() }} Anak Asuh</p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3 pt-2 border-t border-slate-100">
                <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-400">Alamat Lengkap</span>
                <p class="mt-1.5 text-slate-700 leading-relaxed">{{ $asrama->alamat ?: 'Alamat belum dilengkapi.' }}</p>
            </div>
        </div>
    </div>

    {{-- Daftar Anak Asuh di Asrama Ini --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Daftar Anak Asuh di {{ $asrama->nama_asrama }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Relasi aktif anak asuh yang bernaung pada asrama ini</p>
            </div>
            <a href="{{ route('anak-asuh.index', ['asrama_id' => $asrama->id]) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                Kelola Anak Asuh &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                        <th class="py-3 px-4 sm:px-6">Nomor Induk</th>
                        <th class="py-3 px-4">Nama Lengkap</th>
                        <th class="py-3 px-4 text-center">Jenjang</th>
                        <th class="py-3 px-4 text-center">Status Anak</th>
                        <th class="py-3 px-4 text-right sm:px-6">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($asrama->anakAsuh as $anak)
                        <tr class="hover:bg-emerald-50/20">
                            <td class="py-3 px-4 sm:px-6 font-mono text-xs font-bold text-emerald-700 whitespace-nowrap">{{ $anak->nomor_induk }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-900">{{ $anak->nama_lengkap }}</td>
                            <td class="py-3 px-4 text-center">{{ $anak->jenjang_pendidikan }}</td>
                            <td class="py-3 px-4 text-center">{{ $anak->status_anak ?? '-' }}</td>
                            <td class="py-3 px-4 text-right sm:px-6">
                                <a href="{{ route('anak-asuh.show', $anak) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold text-emerald-700 hover:bg-emerald-50 border border-emerald-200 transition-colors">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-xs text-slate-500">
                                Belum ada anak asuh yang terdaftar di asrama ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
