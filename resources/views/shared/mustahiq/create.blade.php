@extends('shared.layouts.app')

@section('title', 'Tambah Data Mustahiq')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 sm:space-y-8">

    {{-- Header Halaman & Breadcrumb --}}
    <div>
        <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
            <a href="{{ auth()->user()?->isAdminCabang() ? route('cabang.dashboard') : route('pusat.dashboard') }}" class="hover:text-emerald-700 transition-colors">Dashboard</a>
            <span>/</span>
            <a href="{{ route('mustahiq.index') }}" class="hover:text-emerald-700 transition-colors">Data Mustahiq</a>
            <span>/</span>
            <span class="text-emerald-800 font-semibold">Tambah Mustahiq</span>
        </div>
        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">
            Tambah Data Mustahiq Baru
        </h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
            Lengkapi identitas mustahiq, golongan penerima manfaat, dan asrama pembinaan.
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

    {{-- Formulir Tambah Mustahiq --}}
    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-8 border-b border-slate-100 bg-gradient-to-r from-emerald-50/40 via-white to-white">
            <h3 class="text-base font-bold text-slate-900">Biodata Mustahiq</h3>
            <p class="text-xs text-slate-500 mt-0.5">Nomor induk dibuat otomatis oleh sistem berdasarkan inisial nama, tahun masuk, dan urutan data mustahiq.</p>
        </div>

        <form method="POST" action="{{ route('mustahiq.store') }}" class="p-5 sm:p-8 space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- Nomor Induk --}}
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="nomor_induk" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            Nomor Induk <span class="text-xs font-normal text-slate-400 lowercase">(otomatis)</span>
                        </label>
                        <span id="nomor_induk_badge" class="hidden text-[10px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Pratinjau Otomatis
                        </span>
                    </div>
                    <div class="relative">
                        <input type="text"
                               id="nomor_induk"
                               name="nomor_induk"
                               value="{{ old('nomor_induk') }}"
                               readonly
                               placeholder="Terisi otomatis setelah nama &amp; tanggal masuk diisi"
                               class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-100 text-slate-700 border @error('nomor_induk') border-rose-400 focus:border-rose-500 focus:ring-rose-500/20 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none cursor-not-allowed font-mono tracking-wide transition-all shadow-inner">
                        <div id="nomor_induk_spinner" class="hidden absolute right-3 top-1/2 -translate-y-1/2">
                            <svg class="animate-spin h-4 w-4 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                        </div>
                    </div>
                    <p id="nomor_induk_hint" class="text-[11px] text-slate-400">
                        Format: <code class="font-mono bg-slate-100 px-1 py-0.5 rounded text-slate-600">INISIAL-TAHUN-URUTAN</code> (contoh: <span class="font-mono text-emerald-700">AS-2026-001</span>). Dihitung otomatis berdasarkan inisial nama, tahun masuk, dan urutan global yang terus berlanjut.
                    </p>
                    <p id="nomor_induk_error" class="hidden text-xs text-rose-600 font-medium"></p>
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
                           value="{{ old('nama_lengkap') }}"
                           required
                           placeholder="Contoh: Ahmad Syarifuddin"
                           class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('nama_lengkap') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                    @error('nama_lengkap')
                        <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jenis Kelamin (Dropdown Laki-laki / Perempuan) --}}
                <div class="space-y-1.5">
                    <label for="jenis_kelamin" class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                        Jenis Kelamin <span class="text-rose-500">*</span>
                    </label>
                    <select id="jenis_kelamin"
                            name="jenis_kelamin"
                            required
                            class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('jenis_kelamin') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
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
                           value="{{ old('usia') }}"
                           required
                           placeholder="Contoh: 17"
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
                            <option value="{{ $asrama->id }}" {{ (string) old('asrama_id', $asramas->count() === 1 ? $asramas->first()->id : '') === (string) $asrama->id ? 'selected' : '' }}>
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
                            <option value="{{ $opt }}" {{ old('golongan') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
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
                           value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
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
                           value="{{ old('tanggal_keluar') }}"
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
                          placeholder="Masukkan alamat tempat tinggal lengkap mustahiq..."
                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm bg-slate-50 hover:bg-slate-100/70 focus:bg-white text-slate-900 border @error('alamat') border-rose-400 @else border-slate-200 focus:border-emerald-500 focus:ring-emerald-500/20 @enderror rounded-xl focus:outline-none focus:ring-2 transition-all">{{ old('alamat') }}</textarea>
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
                    <span>Simpan Data Mustahiq</span>
                </button>
            </div>
        </form>
    </div>

</div>

{{-- Script Penomoran Induk Otomatis Mustahiq --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const namaInput = document.getElementById('nama_lengkap');
    const asramaSelect = document.getElementById('asrama_id');
    const tanggalMasukInput = document.getElementById('tanggal_masuk');
    const nomorIndukInput = document.getElementById('nomor_induk');
    const nomorIndukSpinner = document.getElementById('nomor_induk_spinner');
    const nomorIndukBadge = document.getElementById('nomor_induk_badge');
    const nomorIndukHint = document.getElementById('nomor_induk_hint');
    const nomorIndukError = document.getElementById('nomor_induk_error');

    let debounceTimer = null;
    let abortController = null;

    const defaultHintHtml = 'Format: <code class="font-mono bg-slate-100 px-1 py-0.5 rounded text-slate-600">INISIAL-TAHUN-URUTAN</code> (contoh: <span class="font-mono text-emerald-700">AS-2026-001</span>). Dihitung otomatis berdasarkan inisial nama, tahun masuk, dan urutan global yang terus berlanjut.';

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function setUiState(options) {
        const loading = options.loading ?? false;
        const error = options.error ?? null;
        const preview = options.preview ?? null;

        if (loading) {
            nomorIndukSpinner?.classList.remove('hidden');
            nomorIndukError?.classList.add('hidden');
        } else {
            nomorIndukSpinner?.classList.add('hidden');
        }

        if (error) {
            nomorIndukBadge?.classList.add('hidden');
            if (nomorIndukError) {
                nomorIndukError.textContent = error;
                nomorIndukError.classList.remove('hidden');
            }
        } else {
            nomorIndukError?.classList.add('hidden');
        }

        if (preview) {
            if (nomorIndukInput) {
                nomorIndukInput.value = preview.nomor_induk;
            }
            nomorIndukBadge?.classList.remove('hidden');
            if (nomorIndukHint) {
                const formattedUrut = String(preview.nomor_urut).padStart(3, '0');
                nomorIndukHint.innerHTML = `Pratinjau aktif: <strong class="font-mono text-emerald-700">${escapeHtml(preview.nomor_induk)}</strong> (Inisial ${escapeHtml(preview.inisial)}, Tahun ${escapeHtml(preview.tahun)}, Urutan ke-${escapeHtml(formattedUrut)})`;
            }
        } else if (!loading && !error) {
            nomorIndukBadge?.classList.add('hidden');
            if (nomorIndukHint) {
                nomorIndukHint.innerHTML = defaultHintHtml;
            }
        }
    }

    async function fetchPreview() {
        const nama = namaInput ? namaInput.value.trim() : '';
        const asramaId = asramaSelect ? asramaSelect.value : '';
        const tanggalMasuk = tanggalMasukInput ? tanggalMasukInput.value : '';

        if (!nama || !tanggalMasuk) {
            if (abortController) {
                abortController.abort();
                abortController = null;
            }
            if (nomorIndukInput) {
                nomorIndukInput.value = '';
            }
            setUiState({ loading: false });
            return;
        }

        if (abortController) {
            abortController.abort();
        }
        abortController = new AbortController();

        setUiState({ loading: true });

        try {
            const url = new URL("{{ route('mustahiq.preview-nomor-induk') }}", window.location.origin);
            url.searchParams.set('nama_lengkap', nama);
            url.searchParams.set('tanggal_masuk', tanggalMasuk);
            if (asramaId) {
                url.searchParams.set('asrama_id', asramaId);
            }

            const res = await fetch(url.toString(), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: abortController.signal,
            });

            const data = await res.json();

            if (!res.ok) {
                const errMsg = data.message || (data.errors ? Object.values(data.errors).flat().join(', ') : 'Gagal memuat pratinjau nomor induk.');
                setUiState({ loading: false, error: errMsg });
                return;
            }

            setUiState({ loading: false, preview: data });
        } catch (err) {
            if (err.name === 'AbortError') {
                return;
            }
            setUiState({ loading: false, error: 'Koneksi bermasalah saat memuat pratinjau nomor induk.' });
        }
    }

    function schedulePreview() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchPreview, 300);
    }

    if (namaInput) {
        namaInput.addEventListener('input', schedulePreview);
    }
    if (asramaSelect) {
        asramaSelect.addEventListener('change', schedulePreview);
    }
    if (tanggalMasukInput) {
        tanggalMasukInput.addEventListener('change', schedulePreview);
        tanggalMasukInput.addEventListener('input', schedulePreview);
    }

    if (namaInput?.value.trim() && tanggalMasukInput?.value) {
        fetchPreview();
    }
});
</script>
@endsection
