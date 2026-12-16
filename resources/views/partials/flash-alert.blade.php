@php
    $swalConfig = null;
    $isAuthPage = request()->routeIs('login', 'login.attempt', 'register', 'register.store');

    if (!$isAuthPage) {
        if (session('success')) {
            $swalConfig = [
                'icon' => 'success',
                'title' => 'Berhasil',
                'text' => session('success'),
            ];
        } elseif (session('error')) {
            $swalConfig = [
                'icon' => 'error',
                'title' => 'Gagal',
                'text' => session('error'),
            ];
        } elseif (session('warning')) {
            $swalConfig = [
                'icon' => 'warning',
                'title' => 'Perhatian',
                'text' => session('warning'),
            ];
        } elseif (session('info')) {
            $swalConfig = [
                'icon' => 'info',
                'title' => 'Informasi',
                'text' => session('info'),
            ];
        } elseif ($errors->any()) {
            $swalConfig = [
                'icon' => 'error',
                'title' => 'Gagal',
                'text' => $errors->first(),
            ];
        }
    }
@endphp

<script>
    (function () {
        var loadingSwal = false;
        var pendingCallbacks = [];

        function runCallbacks() {
            while (pendingCallbacks.length) {
                var cb = pendingCallbacks.shift();
                cb();
            }
        }

        function loadLocalSwal(callback) {
            pendingCallbacks.push(callback);
            if (loadingSwal) return;
            loadingSwal = true;

            var css = document.createElement('link');
            css.rel = 'stylesheet';
            css.href = @json(asset('vendor/sweetalert2/sweetalert2.min.css'));
            document.head.appendChild(css);

            var localScript = document.createElement('script');
            localScript.src = @json(asset('vendor/sweetalert2/sweetalert2.min.js'));
            localScript.onload = runCallbacks;
            document.head.appendChild(localScript);
        }

        function ensureSwal(callback) {
            if (typeof Swal !== 'undefined') {
                callback();
                return;
            }
            if (window.__swalAttempted) {
                loadLocalSwal(callback);
                return;
            }
            pendingCallbacks.push(callback);
            if (loadingSwal) return;
            loadingSwal = true;

            var cdnScript = document.createElement('script');
            cdnScript.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11';
            cdnScript.onload = runCallbacks;
            cdnScript.onerror = function () {
                loadingSwal = false;
                loadLocalSwal(function () {});
            };
            document.head.appendChild(cdnScript);
        }

        function withSwalIcon(options, iconName) {
            if (typeof Swal !== 'undefined' && Swal.version && Swal.version.indexOf('8.') === 0) {
                options.type = iconName;
            } else {
                options.icon = iconName;
            }
            return options;
        }

        window.showSwalConfirm = function (message, onConfirm, onCancel) {
            ensureSwal(function () {
                var options = withSwalIcon({
                    title: 'Konfirmasi',
                    text: message,
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }, 'warning');

                Swal.fire(options).then(function (result) {
                    if (result && (result.isConfirmed || result.value)) {
                        if (typeof onConfirm === 'function') onConfirm();
                    } else if (typeof onCancel === 'function') {
                        onCancel();
                    }
                });
            });
        };

        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || form.dataset.swalConfirmed === '1') return;

            var message = form.getAttribute('data-confirm');
            if (!message) return;

            e.preventDefault();
            window.showSwalConfirm(message, function () {
                form.dataset.swalConfirmed = '1';
                form.submit();
            });
        });

        document.addEventListener('change', function (e) {
            var select = e.target;
            if (!select || !select.classList || !select.classList.contains('js-swal-status-select')) return;

            var prefix = select.getAttribute('data-confirm-prefix') || 'Ubah status menjadi';
            var label = select.options[select.selectedIndex] ? select.options[select.selectedIndex].text : select.value;
            var message = prefix + ' ' + label + '?';

            window.showSwalConfirm(
                message,
                function () {
                    if (select.form) select.form.submit();
                },
                function () {
                    if (select.dataset.current !== undefined) {
                        select.value = select.dataset.current;
                    }
                }
            );
        });

        @if ($swalConfig)
            window.addEventListener('DOMContentLoaded', function () {
                var config = @json($swalConfig);
                ensureSwal(function () {
                    Swal.fire(withSwalIcon({
                        title: config.title,
                        text: config.text,
                        timer: 3000,
                        showConfirmButton: false
                    }, config.icon));
                });
            });
        @endif
    })();
</script>
