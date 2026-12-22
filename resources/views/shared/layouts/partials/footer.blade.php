{{-- Footer Minimalis & Rapi SIPEPA (Admin Pendik, Staff Cabang, Manager) --}}
@php
    $footerUser = auth()->user();

    $portalRole = match (true) {
        $footerUser?->isAdminPusat() => __('Portal Admin Pendik'),
        $footerUser?->isPimpinanPusat() => __('Portal Manager'),
        $footerUser?->isAdminCabang() => __('Portal Staff Cabang'),
        default => __('Portal Pendidikan'),
    };

    $portalCabang = $footerUser?->isAdminCabang()
        ? \App\Shared\Auth\CabangSession::getNamaCabang()
        : null;
@endphp

<footer class="no-print mt-auto border-t border-emerald-100/80 bg-white/80 px-4 sm:px-6 lg:px-8 py-4">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
        <p class="text-center sm:text-left">
            &copy; {{ date('Y') }} <strong class="font-bold text-slate-800">SIPEPA</strong>
            <span class="text-slate-300 mx-1.5">&bull;</span>
            <span class="font-medium text-emerald-700">Yayasan Rumah Harapan</span>
            <span class="hidden md:inline text-slate-400"> &mdash; Divisi Pendidikan Anak Asuh</span>
        </p>

        <div class="flex items-center gap-2 text-[11px] text-slate-400 shrink-0">
            <span class="font-medium text-slate-600">{{ $portalRole }}</span>
            @if($portalCabang)
                <span class="text-slate-300">&bull;</span>
                <span class="font-medium text-slate-600">{{ $portalCabang }}</span>
            @endif
            <span class="text-slate-300">&bull;</span>
            <span class="font-semibold text-emerald-600">v1.0</span>
        </div>
    </div>
</footer>
