@extends('shared.layouts.app')

@section('title', 'Edit Mustahiq: ' . $mustahiq->nama_lengkap)

@section('content')
<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8">

    {{-- Header Halaman & Breadcrumb --}}
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ auth()->user()?->isAdminCabang() ? route('cabang.dashboard') : route('pusat.dashboard') }}" class="hover:text-emerald-700 transition-colors">Dashboard</a>
            <span>/</span>
            <a href="{{ route('mustahiq.index') }}" class="hover:text-emerald-700 transition-colors">Data Mustahiq</a>
            <span>/</span>
            <span class="text-emerald-800 font-semibold">Edit Mustahiq</span>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                Edit Data Mustahiq: {{ $mustahiq->nama_lengkap }}
            </h2>
            <span class="font-mono text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                {{ $mustahiq->nomor_induk }}
            </span>
        </div>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
            Perbarui identitas, golongan mustahiq, penempatan asrama, atau tanggal keluar.
        </p>
    </div>

    {{-- Error Alert --}}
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

    {{-- Formulir Edit Mustahiq --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-8 border-b border-slate-100 bg-gradient-to-r from-emerald-50/40 via-white to-white flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Perubahan Informasi Mustahiq</h3>
                <p class="text-xs text-slate-500 mt-0.5">ID Rekaman Database: #{{ $mustahiq->id }}</p>
            </div>
            <span class="text-xs text-slate-400">
                Terdaftar: {{ $mustahiq->created_at ? $mustahiq->created_at->format('d M Y') : '-' }}
            </span>
        </div>

        <form method="POST" action="{{ route('mustahiq.update', $mustahiq) }}" class="p-5 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- Nomor Induk --}}
                <div class="space-y-1.5">
                    <label for="nomor_induk" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Nomor Induk <span class="text-xs font-normal text-slate-400 lowercase">(tetap)</span>
                    </label>
                    <input type="text"
                           id="nomor_induk"
                           name="nomor_induk"
                           value="{{ old('nomor_induk', $mustahiq->nomor_induk) }}"
                           readonly
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-100/90 text-slate-600 border @error('nomor_induk') border-rose-400 @else border-slate-200 @enderror rounded-xl focus:outline-none cursor-not-allowed font-mono tracking-wide shadow-inner">
                    <p class="text-[11px] text-slate-400">Nomor induk bersifat permanen dan tidak dapat diubah setelah terdaftar.</p>
                    @error('nomor_induk')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Lengkap --}}
                <div class="space-y-1.5">
                    <label for="nama_lengkap" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="nama_lengkap"
                           name="nama_lengkap"
                           value="{{ old('nama_lengkap', $mustahiq->nama_lengkap) }}"
                           required
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('nama_lengkap') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('nama_lengkap')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jenis Kelamin --}}
                <div class="space-y-1.5">
                    <label for="jenis_kelamin" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Jenis Kelamin <span class="text-rose-500">*</span>
                    </label>
                    <select id="jenis_kelamin"
                            name="jenis_kelamin"
                            required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('jenis_kelamin') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" {{ old('jenis_kelamin', $mustahiq->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $mustahiq->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Usia --}}
                <div class="space-y-1.5">
                    <label for="usia" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Usia (Tahun) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number"
                           id="usia"
                           name="usia"
                           min="0"
                           max="150"
                           step="1"
                           value="{{ old('usia', $mustahiq->usia) }}"
                           required
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('usia') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('usia')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Asrama --}}
                <div class="space-y-1.5">
                    <label for="asrama_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Asrama <span class="text-rose-500">*</span>
                    </label>
                    <select id="asrama_id"
                            name="asrama_id"
                            required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('asrama_id') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                        <option value="">-- Pilih Asrama --</option>
                        @foreach($asramas as $asrama)
                            <option value="{{ $asrama->id }}" {{ (string) old('asrama_id', $mustahiq->asrama_id) === (string) $asrama->id ? 'selected' : '' }}>
                                {{ $asrama->nama_asrama }} ({{ $asrama->kode_asrama }})
                            </option>
                        @endforeach
                    </select>
                    @error('asrama_id')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Golongan Mustahiq --}}
                <div class="space-y-1.5">
                    <label for="golongan" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Golongan Mustahiq <span class="text-rose-500">*</span>
                    </label>
                    <select id="golongan"
                            name="golongan"
                            required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('golongan') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                        <option value="">-- Pilih Golongan Mustahiq --</option>
                        @foreach($golonganOptions as $opt)
                            <option value="{{ $opt }}" {{ old('golongan', $mustahiq->golongan) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                    @error('golongan')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal Masuk --}}
                <div class="space-y-1.5">
                    <label for="tanggal_masuk" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Tanggal Masuk <span class="text-rose-500">*</span>
                    </label>
                    <input type="date"
                           id="tanggal_masuk"
                           name="tanggal_masuk"
                           value="{{ old('tanggal_masuk', $mustahiq->tanggal_masuk?->format('Y-m-d')) }}"
                           required
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('tanggal_masuk') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('tanggal_masuk')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal Keluar --}}
                <div class="space-y-1.5">
                    <label for="tanggal_keluar" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Tanggal Keluar
                    </label>
                    <input type="date"
                           id="tanggal_keluar"
                           name="tanggal_keluar"
                           value="{{ old('tanggal_keluar', $mustahiq->tanggal_keluar?->format('Y-m-d')) }}"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('tanggal_keluar') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    <p class="text-[11px] text-slate-400">Kosongkan apabila mustahiq masih berstatus aktif.</p>
                    @error('tanggal_keluar')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Alamat Lengkap --}}
            <div class="space-y-1.5">
                <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Alamat Lengkap <span class="text-rose-500">*</span>
                </label>
                <textarea id="alamat"
                          name="alamat"
                          rows="3"
                          required
                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('alamat') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">{{ old('alamat', $mustahiq->alamat) }}</textarea>
                @error('alamat')
                    <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('mustahiq.index') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs sm:text-sm font-semibold transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 active:scale-95 text-white text-xs sm:text-sm font-semibold shadow-md shadow-orange-500/25 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
