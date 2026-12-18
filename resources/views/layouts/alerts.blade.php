@if (session('success'))
    <div
        class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4 position-relative overflow-hidden coop-auto-alert"
        role="alert"
        data-auto-dismiss="5000"
    >
        <div class="d-flex align-items-center">
            <strong class="me-2">Berhasil:</strong>
            <span>{{ session('success') }}</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
        <span
            class="coop-alert-progress bg-success"
            style="position: absolute; left: 0; bottom: 0; height: 3px; width: 100%; opacity: 0.45; transform-origin: left center;"
            aria-hidden="true"
        ></span>
    </div>
@endif

@if (session('error'))
    <div
        class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4 position-relative overflow-hidden coop-auto-alert"
        role="alert"
        data-auto-dismiss="6000"
    >
        <div class="d-flex align-items-center">
            <strong class="me-2">Perhatian:</strong>
            <span>{{ session('error') }}</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
        <span
            class="coop-alert-progress bg-danger"
            style="position: absolute; left: 0; bottom: 0; height: 3px; width: 100%; opacity: 0.45; transform-origin: left center;"
            aria-hidden="true"
        ></span>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
        <div class="fw-semibold mb-1">Terdapat kesalahan pada isian formulir:</div>
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup daftar kesalahan"></button>
    </div>
@endif

@if (session('success') || session('error'))
    @once
        @push('scripts')
        <script>
            (function () {
                document.querySelectorAll('[data-auto-dismiss]').forEach(function (alertEl) {
                    var duration = parseInt(alertEl.getAttribute('data-auto-dismiss') || '5000', 10);
                    var progressBar = alertEl.querySelector('.coop-alert-progress');
                    var remaining = duration;
                    var startedAt = Date.now();
                    var timerId = null;

                    function closeAlert() {
                        if (!document.body.contains(alertEl)) {
                            return;
                        }
                        if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                            bootstrap.Alert.getOrCreateInstance(alertEl).close();
                        } else {
                            alertEl.classList.remove('show');
                            window.setTimeout(function () {
                                alertEl.remove();
                            }, 200);
                        }
                    }

                    function startTimer() {
                        startedAt = Date.now();
                        if (progressBar) {
                            progressBar.style.transition = 'transform ' + remaining + 'ms linear';
                            window.requestAnimationFrame(function () {
                                progressBar.style.transform = 'scaleX(0)';
                            });
                        }
                        timerId = window.setTimeout(closeAlert, remaining);
                    }

                    function pauseTimer() {
                        if (timerId !== null) {
                            window.clearTimeout(timerId);
                            timerId = null;
                        }
                        remaining = Math.max(0, remaining - (Date.now() - startedAt));
                        if (progressBar) {
                            var ratio = duration > 0 ? (remaining / duration) : 0;
                            progressBar.style.transition = 'none';
                            progressBar.style.transform = 'scaleX(' + ratio + ')';
                        }
                    }

                    alertEl.addEventListener('mouseenter', pauseTimer);
                    alertEl.addEventListener('mouseleave', function () {
                        if (remaining > 0) {
                            startTimer();
                        } else {
                            closeAlert();
                        }
                    });

                    startTimer();
                });
            })();
        </script>
        @endpush
    @endonce
@endif
