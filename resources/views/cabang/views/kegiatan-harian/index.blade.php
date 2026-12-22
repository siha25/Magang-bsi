{{-- BAGIAN: PENGURUS CABANG - Daftar Kegiatan Harian Cabang --}}
@extends('cabang.layout.app')

@section('title', 'Kegiatan Harian - ' . ($cabang?->nama_asrama ?? ''))
@section('header_title', 'Kegiatan Harian')

@section('content')
<div class="space-y-6 sm:space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('cabang.dashboard') }}" class="hover:text-emerald-700 transition-colors">Dashboard</a>
                <span>/</span>
                <span class="text-emerald-800 font-semibold">Kegiatan Harian</span>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Kegiatan Harian Santri</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Catatan aktivitas harian cabang <strong>{{ $cabang?->nama_asrama }}</strong> ({{ $cabang?->wilayah }}).</p>
        </div>

        <a href="{{ route('cabang.kegiatan-harian.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-orange-500 hover:bg-orange-600 text-white text-xs sm:text-sm font-semibold shadow-md shadow-orange-500/25 transition-all">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Kegiatan</span>
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1 text-xs sm:text-sm font-medium">{{ session('success') }}</div>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-emerald-100/90 shadow-sm overflow-hidden">
        {{-- Filter Bar --}}
        <div class="p-5 sm:p-6 border-b border-slate-100 bg-gradient-to-r from-emerald-50/30 via-white to-white">
            <form method="GET" action="{{ route('cabang.kegiatan-harian.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                <div>
                    <label for="filter-tanggal" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tanggal</label>
                    <input id="filter-tanggal" type="date" name="tanggal" value="{{ request('tanggal') }}" class="w-full h-10 px-3 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </div>
                <div>
                    <label for="filter-kategori" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Kategori</label>
                    <select id="filter-kategori" name="kategori" class="w-full h-10 px-3 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <option value="">Semua Kategori</option>
                        <option value="belajar" {{ request('kategori') === 'belajar' ? 'selected' : '' }}>Belajar</option>
                        <option value="muhadhoroh" {{ request('kategori') === 'muhadhoroh' ? 'selected' : '' }}>Muhadhoroh</option>
                        <option value="olahraga" {{ request('kategori') === 'olahraga' ? 'selected' : '' }}>Olahraga</option>
                        <option value="acara_donatur" {{ request('kategori') === 'acara_donatur' ? 'selected' : '' }}>Acara Donatur</option>
                        <option value="bersih_bersih" {{ request('kategori') === 'bersih_bersih' ? 'selected' : '' }}>Bersih-bersih</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="h-10 flex-1 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition-colors cursor-pointer">Terapkan Filter</button>
                    @if(request()->hasAny(['tanggal', 'kategori']))
                        <a href="{{ route('cabang.kegiatan-harian.index') }}" class="h-10 inline-flex items-center justify-center px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold transition-colors">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        {{-- Tabel Kegiatan --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Kategori</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Nama Kegiatan</th>
                        <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Dokumentasi</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Waktu</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Peserta</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Penginput</th>
                        <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-slate-500 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($kegiatans as $kegiatan)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-4 py-3 text-xs text-slate-700 whitespace-nowrap">{{ $kegiatan->tanggal_kegiatan?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-xs whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    {{ $kegiatan->kategori_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs whitespace-nowrap">
                                <span class="font-bold text-slate-900 block">{{ $kegiatan->nama_kegiatan }}</span>
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                @php
                                    $daftarFoto = $kegiatan->semua_foto;
                                @endphp
                                @if(count($daftarFoto) > 0)
                                    <button type="button"
                                            onclick="openKegiatanLightbox(this)"
                                            data-fotos="{{ json_encode($daftarFoto) }}"
                                            data-title="{{ $kegiatan->nama_kegiatan }}"
                                            data-subtitle="{{ $kegiatan->tanggal_kegiatan?->format('d/m/Y') ?? '' }}"
                                            class="inline-flex items-center gap-2 px-2.5 py-1.5 rounded-2xl bg-emerald-50 hover:bg-emerald-100/90 border border-emerald-300 text-emerald-800 text-xs font-medium transition-all shadow-2xs hover:shadow-xs cursor-pointer group">
                                        <img src="{{ $daftarFoto[0]['url'] }}" alt="Dokumentasi" class="w-6 h-6 rounded-md object-cover border border-emerald-300 shrink-0 group-hover:scale-105 transition-transform" onerror="this.style.display='none'">
                                        <span class="font-semibold text-emerald-800">{{ count($daftarFoto) > 1 ? 'Lihat (' . count($daftarFoto) . ' Foto)' : 'Lihat Foto' }}</span>
                                    </button>
                                @else
                                    <span class="text-xs text-slate-300 font-medium">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">{{ $kegiatan->jam_mulai_format }} - {{ $kegiatan->jam_selesai_format }}</td>
                            <td class="px-4 py-3 text-xs text-slate-700 whitespace-nowrap">{{ $kegiatan->jumlah_peserta }} anak</td>
                            <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $kegiatan->penginput?->name ?? 'Pengurus' }}</td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <a href="{{ route('cabang.kegiatan-harian.show', $kegiatan->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-medium text-emerald-700 hover:bg-emerald-50 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-xs text-slate-500">
                                Belum ada kegiatan harian yang tercatat di cabang ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kegiatans->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $kegiatans->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Lightbox Foto Dokumentasi --}}
<div id="lightbox-modal" class="fixed inset-0 z-50 hidden bg-slate-950/80 backdrop-blur-xs p-4 flex items-center justify-center transition-all opacity-0" onclick="if(event.target === this) closeLightbox()">
    <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-100 transform transition-all scale-95" id="lightbox-card">
        {{-- Header Modal dengan Tombol Kembali --}}
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/60">
            <div>
                <h3 id="lightbox-title" class="text-sm font-bold text-slate-900">Dokumentasi Kegiatan</h3>
                <p id="lightbox-subtitle" class="text-xs text-slate-500 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeLightbox()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors cursor-pointer" title="Kembali ke halaman">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </button>
        </div>

        {{-- Preview Gambar --}}
        <div class="relative p-6 bg-slate-900/5 flex items-center justify-center max-h-[70vh] overflow-hidden">
            <button type="button" id="lightbox-prev-btn" onclick="prevLightboxImage()" class="hidden absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-slate-700 shadow-md flex items-center justify-center transition-all cursor-pointer disabled:opacity-40" aria-label="Foto sebelumnya">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
            </button>
            <img id="lightbox-img" src="" alt="Dokumentasi Full" class="max-h-[65vh] w-auto max-w-full rounded-2xl object-contain shadow-lg">
            <button type="button" id="lightbox-next-btn" onclick="nextLightboxImage()" class="hidden absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-slate-700 shadow-md flex items-center justify-center transition-all cursor-pointer disabled:opacity-40" aria-label="Foto berikutnya">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
            </button>
            <span id="lightbox-counter" class="hidden absolute bottom-3 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full bg-slate-900/75 text-white text-[11px] font-semibold"></span>
        </div>

        {{-- Footer Modal dengan Tombol Kembali & Download --}}
        <div class="px-6 py-3.5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 bg-slate-50/50">
            <button type="button" onclick="closeLightbox()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Daftar Kegiatan</span>
            </button>
            <a id="lightbox-download" href="" target="_blank" download class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                <span>Buka / Unduh Foto</span>
            </a>
        </div>
    </div>
</div>

<script>
    window._lightboxItems = [];
    window._lightboxIndex = 0;
    window._lightboxDate = '';

    function openKegiatanLightbox(btn) {
        let fotos = [];
        try {
            fotos = JSON.parse(btn.dataset.fotos || '[]');
        } catch (e) {
            fotos = [];
        }
        if (!fotos.length) return;

        window._lightboxItems = fotos;
        window._lightboxIndex = 0;
        window._lightboxDate = btn.dataset.subtitle || '';

        const titleEl = document.getElementById('lightbox-title');
        if (titleEl) titleEl.textContent = btn.dataset.title || 'Dokumentasi Kegiatan';

        updateLightboxGallery();
        showLightboxModal();
    }

    function openLightbox(imageUrl, title, subtitle) {
        if (!imageUrl) return;
        window._lightboxItems = [{ url: imageUrl, nama: 'Dokumentasi Kegiatan' }];
        window._lightboxIndex = 0;
        window._lightboxDate = subtitle || '';

        const titleEl = document.getElementById('lightbox-title');
        if (titleEl) titleEl.textContent = title || 'Dokumentasi Kegiatan';

        updateLightboxGallery();
        showLightboxModal();
    }

    function showLightboxModal() {
        const modal = document.getElementById('lightbox-modal');
        const card = document.getElementById('lightbox-card');
        if (!modal) return;

        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            if (card) {
                card.classList.remove('scale-95');
                card.classList.add('scale-100');
            }
        }, 10);
    }

    function updateLightboxGallery() {
        const items = window._lightboxItems || [];
        if (!items.length) return;

        if (window._lightboxIndex < 0) window._lightboxIndex = 0;
        if (window._lightboxIndex >= items.length) window._lightboxIndex = items.length - 1;

        const current = items[window._lightboxIndex];
        const img = document.getElementById('lightbox-img');
        const subtitleEl = document.getElementById('lightbox-subtitle');
        const counterEl = document.getElementById('lightbox-counter');
        const downloadEl = document.getElementById('lightbox-download');
        const prevBtn = document.getElementById('lightbox-prev-btn');
        const nextBtn = document.getElementById('lightbox-next-btn');

        if (img) {
            img.src = current.url;
            img.alt = current.nama || 'Dokumentasi Full';
        }
        if (downloadEl) downloadEl.href = current.url;

        const parts = [];
        if (window._lightboxDate) parts.push('Tanggal: ' + window._lightboxDate);
        if (current.nama && items.length > 1) parts.push(current.nama + (current.ukuran ? ' (' + current.ukuran + ')' : ''));
        if (subtitleEl) subtitleEl.textContent = parts.join(' • ');

        if (items.length <= 1) {
            if (counterEl) counterEl.classList.add('hidden');
            if (prevBtn) prevBtn.classList.add('hidden');
            if (nextBtn) nextBtn.classList.add('hidden');
        } else {
            if (counterEl) {
                counterEl.textContent = (window._lightboxIndex + 1) + ' / ' + items.length;
                counterEl.classList.remove('hidden');
            }
            if (prevBtn) {
                prevBtn.classList.remove('hidden');
                prevBtn.disabled = (window._lightboxIndex === 0);
            }
            if (nextBtn) {
                nextBtn.classList.remove('hidden');
                nextBtn.disabled = (window._lightboxIndex === items.length - 1);
            }
        }
    }

    function prevLightboxImage() {
        if (window._lightboxIndex > 0) {
            window._lightboxIndex--;
            updateLightboxGallery();
        }
    }

    function nextLightboxImage() {
        if (window._lightboxIndex < (window._lightboxItems || []).length - 1) {
            window._lightboxIndex++;
            updateLightboxGallery();
        }
    }

    function closeLightbox() {
        const modal = document.getElementById('lightbox-modal');
        const card = document.getElementById('lightbox-card');
        if (!modal) return;

        modal.classList.add('opacity-0');
        if (card) {
            card.classList.remove('scale-100');
            card.classList.add('scale-95');
        }
        setTimeout(() => {
            modal.classList.add('hidden');
            const img = document.getElementById('lightbox-img');
            if (img) img.src = '';
        }, 200);
    }

    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('lightbox-modal');
        if (!modal || modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            prevLightboxImage();
        } else if (e.key === 'ArrowRight') {
            nextLightboxImage();
        }
    });
</script>
@endsection
