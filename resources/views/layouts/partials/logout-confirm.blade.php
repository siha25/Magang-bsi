{{-- Konfirmasi Logout menggunakan SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function () {
        if (window.__logoutConfirmBound) {
            return;
        }
        window.__logoutConfirmBound = true;

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || !form.matches('form[data-logout-form]')) {
                return;
            }

            if (form.dataset.confirmed === 'true') {
                return;
            }

            event.preventDefault();

            if (typeof toggleUserMenu === 'function') {
                toggleUserMenu(false);
            }

            const title = @json(__('Konfirmasi Keluar'));
            const text = @json(__('Apakah Anda yakin ingin keluar dari sistem?'));
            const confirmButtonText = @json(__('Ya, Keluar'));
            const cancelButtonText = @json(__('Batal'));

            if (typeof Swal === 'undefined') {
                if (window.confirm(text)) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
                return;
            }

            const isDark = document.documentElement.classList.contains('dark');

            Swal.fire({
                title: title,
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: confirmButtonText,
                cancelButtonText: cancelButtonText,
                reverseButtons: true,
                focusCancel: true,
                background: isDark ? '#13221c' : '#ffffff',
                color: isDark ? '#f1f5f9' : '#0f172a',
                confirmButtonColor: '#e11d48',
                cancelButtonColor: isDark ? '#334155' : '#64748b',
                customClass: {
                    popup: 'rounded-2xl border ' + (isDark ? 'border-emerald-900/60' : 'border-slate-200/80'),
                    confirmButton: 'rounded-xl font-semibold px-4 py-2.5',
                    cancelButton: 'rounded-xl font-semibold px-4 py-2.5',
                },
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });
        });
    })();
</script>
