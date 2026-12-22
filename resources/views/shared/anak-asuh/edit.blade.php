@extends('shared.layouts.app')

@section('title', 'Edit Anak Asuh: ' . $anakAsuh->nama_lengkap)

@section('content')
<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8">

    {{-- Header Halaman & Breadcrumb --}}
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ route('dashboard') }}" class="hover:text-emerald-700 transition-colors">Dashboard</a>
            <span>/</span>
            <a href="{{ route('anak-asuh.index') }}" class="hover:text-emerald-700 transition-colors">Data Anak Asuh</a>
            <span>/</span>
            <span class="text-emerald-800 font-semibold">Edit Anak Asuh</span>
        </div>
        <div class="flex items-center gap-3">
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
                Edit Data Anak Asuh: {{ $anakAsuh->nama_lengkap }}
            </h2>
            <span class="font-mono text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-md">
                {{ $anakAsuh->nomor_induk }}
            </span>
        </div>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
            Perbarui informasi biodata, asrama penempatan, jenjang pendidikan, atau status anak asuh.
        </p>
    </div>

    {{-- Error Alert Ringkasan --}}
    @if(isset($errors) && $errors->any())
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

    {{-- Formulir Edit Anak Asuh --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-8 border-b border-slate-100 bg-gradient-to-r from-emerald-50/40 via-white to-white flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-slate-900">Perubahan Informasi Anak Asuh</h3>
                <p class="text-xs text-slate-500 mt-0.5">ID Rekaman Database: #{{ $anakAsuh->id }}</p>
            </div>
            <span class="text-xs text-slate-400">
                Terdaftar: {{ $anakAsuh->created_at ? $anakAsuh->created_at->format('d M Y') : '-' }}
            </span>
        </div>

        <form method="POST" action="{{ route('anak-asuh.update', $anakAsuh) }}" class="p-5 sm:p-8 space-y-6">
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
                           value="{{ old('nomor_induk', $anakAsuh->nomor_induk) }}"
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
                           value="{{ old('nama_lengkap', $anakAsuh->nama_lengkap) }}"
                           required
                           placeholder="Contoh: Muhammad Fatih Ridwan" 
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('nama_lengkap') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('nama_lengkap')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jenis Kelamin --}}
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Jenis Kelamin <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3 pt-1">
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-white cursor-pointer transition-all">
                            <input type="radio" 
                                   name="jenis_kelamin" 
                                   value="L" 
                                   {{ old('jenis_kelamin', $anakAsuh->jenis_kelamin) === 'L' ? 'checked' : '' }}
                                   class="text-emerald-600 focus:ring-emerald-500">
                            <span class="text-xs sm:text-sm font-semibold text-slate-800">Laki-laki (L)</span>
                        </label>
                        <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-white cursor-pointer transition-all">
                            <input type="radio" 
                                   name="jenis_kelamin" 
                                   value="P" 
                                   {{ old('jenis_kelamin', $anakAsuh->jenis_kelamin) === 'P' ? 'checked' : '' }}
                                   class="text-emerald-600 focus:ring-emerald-500">
                            <span class="text-xs sm:text-sm font-semibold text-slate-800">Perempuan (P)</span>
                        </label>
                    </div>
                    @error('jenis_kelamin')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Asrama Pilihan (Aktif + Asrama Lama Terhubung) --}}
                <div class="space-y-1.5">
                    <label for="asrama_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Asrama Binaan <span class="text-rose-500">*</span>
                    </label>
                    <select id="asrama_id" 
                            name="asrama_id" 
                            required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('asrama_id') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                        <option value="">-- Pilih Asrama --</option>
                        @foreach($asramas as $asrama)
                            <option value="{{ $asrama->id }}" {{ (string)old('asrama_id', $anakAsuh->asrama_id) === (string)$asrama->id ? 'selected' : '' }}>
                                {{ $asrama->nama_asrama }} ({{ $asrama->kode_asrama }}) 
                                @if(!$asrama->status_aktif)
                                    [Asrama Terhubung Saat Ini - Status Nonaktif]
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-slate-400">Asrama yang sedang terhubung tetap dapat dipertahankan meskipun berstatus nonaktif.</p>
                    @error('asrama_id')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tempat Lahir --}}
                <div class="space-y-1.5">
                    <label for="tempat_lahir" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Tempat Lahir
                    </label>
                    <input type="text" 
                           id="tempat_lahir" 
                           name="tempat_lahir" 
                           value="{{ old('tempat_lahir', $anakAsuh->tempat_lahir) }}"
                           placeholder="Contoh: Bandung" 
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('tempat_lahir') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('tempat_lahir')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal Lahir --}}
                <div class="space-y-1.5">
                    <label for="tanggal_lahir" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Tanggal Lahir
                    </label>
                    <input type="date" 
                           id="tanggal_lahir" 
                           name="tanggal_lahir" 
                           value="{{ old('tanggal_lahir', $anakAsuh->tanggal_lahir?->format('Y-m-d')) }}"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('tanggal_lahir') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('tanggal_lahir')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jenjang Pendidikan --}}
                <div class="space-y-1.5">
                    <label for="jenjang_pendidikan" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Jenjang Pendidikan <span class="text-rose-500">*</span>
                    </label>
                    <select id="jenjang_pendidikan" 
                            name="jenjang_pendidikan" 
                            required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('jenjang_pendidikan') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                        <option value="">-- Pilih Jenjang --</option>
                        <option value="SD" {{ old('jenjang_pendidikan', $anakAsuh->jenjang_pendidikan) === 'SD' ? 'selected' : '' }}>SD / MI Sederajat</option>
                        <option value="SMP" {{ old('jenjang_pendidikan', $anakAsuh->jenjang_pendidikan) === 'SMP' ? 'selected' : '' }}>SMP / MTs Sederajat</option>
                        <option value="SMA" {{ old('jenjang_pendidikan', $anakAsuh->jenjang_pendidikan) === 'SMA' ? 'selected' : '' }}>SMA / SMK / MA Sederajat</option>
                    </select>
                    @error('jenjang_pendidikan')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kelas --}}
                <div class="space-y-1.5">
                    <label for="kelas" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Kelas
                    </label>
                    <input type="text" 
                           id="kelas" 
                           name="kelas" 
                           value="{{ old('kelas', $anakAsuh->kelas) }}"
                           placeholder="Contoh: Kelas 4, Kelas 7, Kelas 10" 
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('kelas') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('kelas')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal Masuk --}}
                <div class="space-y-1.5">
                    <label for="tanggal_masuk" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Tanggal Masuk Asrama
                    </label>
                    <input type="date" 
                           id="tanggal_masuk" 
                           name="tanggal_masuk" 
                           value="{{ old('tanggal_masuk', $anakAsuh->tanggal_masuk?->format('Y-m-d')) }}"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('tanggal_masuk') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('tanggal_masuk')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tahun Keluar --}}
                <div class="space-y-1.5">
                    <label for="tahun_keluar" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Tahun Keluar
                    </label>
                    <input type="number"
                           id="tahun_keluar"
                           name="tahun_keluar"
                           min="1990"
                           max="{{ (int) date('Y') + 5 }}"
                           step="1"
                           value="{{ old('tahun_keluar', $anakAsuh->tahun_keluar) }}"
                           placeholder="Contoh: {{ date('Y') }} (kosongkan jika aktif)"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('tahun_keluar') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all font-mono">
                    <p class="text-[11px] text-slate-400">Diisi format 4 digit tahun apabila anak asuh sudah keluar dari asrama.</p>
                    @error('tahun_keluar')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Ayah --}}
                <div class="space-y-1.5">
                    <label for="nama_ayah" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Nama Ayah
                    </label>
                    <input type="text"
                           id="nama_ayah"
                           name="nama_ayah"
                           value="{{ old('nama_ayah', $anakAsuh->nama_ayah) }}"
                           placeholder="Masukkan nama lengkap ayah kandung"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('nama_ayah') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('nama_ayah')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nama Ibu --}}
                <div class="space-y-1.5">
                    <label for="nama_ibu" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Nama Ibu
                    </label>
                    <input type="text"
                           id="nama_ibu"
                           name="nama_ibu"
                           value="{{ old('nama_ibu', $anakAsuh->nama_ibu) }}"
                           placeholder="Masukkan nama lengkap ibu kandung"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('nama_ibu') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('nama_ibu')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Anak --}}
                <div class="space-y-1.5">
                    <label for="status_anak" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Status Anak
                    </label>
                    <select id="status_anak"
                            name="status_anak"
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('status_anak') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                        <option value="">-- Pilih Status Anak --</option>
                        <option value="Yatim" {{ old('status_anak', $anakAsuh->status_anak) === 'Yatim' ? 'selected' : '' }}>Yatim</option>
                        <option value="Piatu" {{ old('status_anak', $anakAsuh->status_anak) === 'Piatu' ? 'selected' : '' }}>Piatu</option>
                        <option value="Dhuafa" {{ old('status_anak', $anakAsuh->status_anak) === 'Dhuafa' ? 'selected' : '' }}>Dhuafa</option>
                    </select>
                    @error('status_anak')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Aktif --}}
                <div class="space-y-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Status Keaktifan
                    </label>
                    <div class="pt-2">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" 
                                   name="status_aktif" 
                                   value="1" 
                                   class="sr-only peer" 
                                   {{ old('status_aktif', $anakAsuh->status_aktif) ? 'checked' : '' }}>
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-emerald-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                            <span class="ml-3 text-xs sm:text-sm font-medium text-slate-700">
                                Aktif sebagai anak asuh binaan
                            </span>
                        </label>
                    </div>
                    @error('status_aktif')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Alamat Tempat Tinggal --}}
            <div class="space-y-1.5">
                <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Alamat Tempat Tinggal
                </label>
                <textarea id="alamat"
                          name="alamat"
                          rows="2"
                          placeholder="Masukkan alamat tempat tinggal asal / keluarga anak asuh..."
                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('alamat') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">{{ old('alamat', $anakAsuh->alamat) }}</textarea>
                @error('alamat')
                    <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Catatan --}}
            <div class="space-y-1.5">
                <label for="catatan" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                    Catatan Tambahan
                </label>
                <textarea id="catatan" 
                          name="catatan" 
                          rows="3" 
                          placeholder="Catatan riwayat khusus, kondisi kesehatan, atau latar belakang anak asuh..." 
                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('catatan') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">{{ old('catatan', $anakAsuh->catatan) }}</textarea>
                @error('catatan')
                    <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                @can('delete', $anakAsuh)
                <button type="button" 
                        onclick="confirmDeleteAnakAsuh()" 
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100/80 active:scale-95 text-rose-700 text-xs sm:text-sm font-semibold transition-all">
                    <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                    <span>Hapus Data Anak Asuh</span>
                </button>
                @else
                <div></div>
                @endcan

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('anak-asuh.index') }}" 
                       class="px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs sm:text-sm font-semibold transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 active:scale-95 text-white text-xs sm:text-sm font-semibold shadow-md shadow-orange-500/25 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    @can('delete', $anakAsuh)
    {{-- Form Hapus Anak Asuh (Terpisah dari Form Edit) --}}
    <form id="form-delete-anak-asuh" 
          action="{{ route('anak-asuh.destroy', $anakAsuh) }}" 
          method="POST" 
          class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <script>
    function confirmDeleteAnakAsuh() {
        const nama = @json($anakAsuh->nama_lengkap);
        const nomor = @json($anakAsuh->nomor_induk);
        if (confirm(`Apakah Anda yakin ingin menghapus data anak asuh "${nama}" (${nomor})?\n\nPerhatian: Data yang dihapus tidak dapat dikembalikan.`)) {
            document.getElementById('form-delete-anak-asuh').submit();
        }
    }
    </script>
    @endcan

</div>
@endsection
