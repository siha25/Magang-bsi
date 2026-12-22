@extends('shared.layouts.app')

@section('title', 'Edit Cabang: ' . $cabang->nama_cabang)

@section('content')
<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8">

    {{-- Header Halaman & Breadcrumb --}}
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ route('dashboard') }}" class="hover:text-emerald-700 transition-colors">Dashboard</a>
            <span>/</span>
            <a href="{{ route('cabang.index') }}" class="hover:text-emerald-700 transition-colors">Data Cabang</a>
            <span>/</span>
            <span class="text-emerald-800 font-semibold">Edit Cabang</span>
        </div>
        <div class="flex items-center gap-3">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                Edit Data Cabang: {{ $cabang->nama_cabang }}
            </h2>
            <span class="font-mono text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                {{ $cabang->kode_cabang }}
            </span>
        </div>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
            Perbarui informasi asrama, penanggung jawab, wilayah, atau status operasional cabang ini.
        </p>
    </div>

    {{-- Error Alert Ringkasan --}}
    @if($errors->any())
    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm shadow-xs">
        <div class="flex items-center gap-2 font-bold mb-1">
            <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Terdapat beberapa kesalahan pengisian formulir:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 pl-1 text-rose-700 text-xs">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Formulir Edit Cabang --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-8 border-b border-slate-100 bg-gradient-to-r from-emerald-50/40 via-white to-white flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Perubahan Informasi Asrama</h3>
                <p class="text-xs text-slate-500 mt-0.5">ID Rekaman Database: #{{ $cabang->id }}</p>
            </div>
            <span class="text-xs text-slate-400">
                Terdaftar: {{ $cabang->created_at ? $cabang->created_at->format('d M Y') : '-' }}
            </span>
        </div>

        <form method="POST" action="{{ route('cabang.update', $cabang) }}" class="p-5 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- Kode Cabang --}}
                <div class="space-y-1.5">
                    <label for="kode_cabang" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Kode Cabang <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           id="kode_cabang" 
                           name="kode_cabang" 
                           value="{{ old('kode_cabang', $cabang->kode_cabang) }}"
                           required
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('kode_cabang') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all font-mono">
                    <p class="text-[11px] text-slate-400">Kode unik pengenal asrama.</p>
                    @error('kode_cabang')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Cabang --}}
                <div class="space-y-1.5">
                    <label for="nama_cabang" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Nama Cabang Asrama <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           id="nama_cabang" 
                           name="nama_cabang" 
                           value="{{ old('nama_cabang', $cabang->nama_cabang) }}"
                           required
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('nama_cabang') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('nama_cabang')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Wilayah --}}
                <div class="space-y-1.5">
                    <label for="wilayah" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Wilayah / Kota
                    </label>
                    <input type="text" 
                           id="wilayah" 
                           name="wilayah" 
                           value="{{ old('wilayah', $cabang->wilayah) }}"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('wilayah') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('wilayah')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Penanggung Jawab / Kepala Asrama --}}
                <div class="space-y-1.5">
                    <label for="penanggung_jawab" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Penanggung Jawab / Kepala Asrama
                    </label>
                    <input type="text" 
                           id="penanggung_jawab" 
                           name="penanggung_jawab" 
                           value="{{ old('penanggung_jawab', $cabang->penanggung_jawab) }}"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('penanggung_jawab') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('penanggung_jawab')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nomor Telepon --}}
                <div class="space-y-1.5">
                    <label for="nomor_telepon" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Nomor Telepon / WhatsApp
                    </label>
                    <input type="text" 
                           id="nomor_telepon" 
                           name="nomor_telepon" 
                           value="{{ old('nomor_telepon', $cabang->nomor_telepon) }}"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('nomor_telepon') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all font-mono">
                    @error('nomor_telepon')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Aktif --}}
                <div class="space-y-1.5 flex flex-col justify-center">
                    <span class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                        Status Operasional
                    </span>
                    <label class="relative inline-flex items-center gap-3 cursor-pointer select-none">
                        <input type="checkbox" 
                               name="status_aktif" 
                               value="1" 
                               class="sr-only peer"
                               {{ old('status_aktif', $cabang->status_aktif ? '1' : '0') == '1' ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-emerald-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800">Cabang Berstatus Aktif</span>
                    </label>
                    <p class="text-[11px] text-slate-400">Jika dinonaktifkan, cabang tidak akan muncul saat menginput evaluasi baru.</p>
                </div>
            </div>

            {{-- Alamat Lengkap --}}
            <div class="space-y-1.5">
                <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Alamat Lengkap Asrama
                </label>
                <textarea id="alamat" 
                          name="alamat" 
                          rows="3" 
                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('alamat') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">{{ old('alamat', $cabang->alamat) }}</textarea>
                @error('alamat')
                    <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Batal & Simpan --}}
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('cabang.index') }}" 
                   class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs sm:text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 active:scale-95 text-white text-xs sm:text-sm font-bold shadow-md shadow-orange-500/25 transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
