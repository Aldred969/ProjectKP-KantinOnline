@php
    $notifContext = $context ?? 'pembeli';
    $isPenjualContext = $notifContext === \App\Models\OrderNotification::CONTEXT_PENJUAL;
    $panelId = 'orderNotifPanel_' . $notifContext;
    $unreadCount = (int) ($unreadNotificationsCount ?? 0);
@endphp

<section
    class="card card-coop shadow-sm p-4 mb-4"
    id="{{ $panelId }}"
    data-notif-panel="true"
    data-notif-context="{{ $notifContext }}"
    data-poll-url="{{ route('notifications.poll', ['context' => $notifContext]) }}"
    data-read-all-url="{{ route('notifications.read-all') }}"
    aria-labelledby="{{ $panelId }}_heading"
>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="width: 38px; height: 38px;" aria-hidden="true">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </span>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h2 id="{{ $panelId }}_heading" class="h6 fw-bold mb-0">
                        {{ $isPenjualContext ? 'Notifikasi Pesanan Masuk & Rating Pembeli' : 'Notifikasi Proses Pesanan Saya' }}
                    </h2>
                    <span
                        class="badge {{ $unreadCount > 0 ? 'bg-danger' : 'bg-secondary' }} tabular-nums"
                        data-notif-unread-badge
                    >
                        {{ $unreadCount }} Belum Dibaca
                    </span>
                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle small">
                        Pembaruan Otomatis
                    </span>
                </div>
                <div class="small text-muted-coop">
                    {{ $isPenjualContext
                        ? 'Menampilkan notifikasi setiap ada pesanan baru masuk dan saat pembeli memberikan rating atau ulasan.'
                        : 'Menampilkan perkembangan proses pesanan Anda secara langsung: Pesanan Baru, Diproses, hingga Siap.' }}
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-notif-refresh>
                Segarkan
            </button>
            <form action="{{ route('notifications.read-all') }}" method="POST" class="d-inline m-0" data-notif-read-all-form>
                @csrf
                <input type="hidden" name="context" value="{{ $notifContext }}">
                <button
                    type="submit"
                    class="btn btn-sm btn-outline-primary"
                    data-notif-read-all-btn
                    {{ $unreadCount === 0 ? 'disabled' : '' }}
                >
                    Tandai Semua Dibaca
                </button>
            </form>
        </div>
    </div>

    <!-- Filter Interaktif Notifikasi Sesuai Role -->
    <div class="d-flex flex-wrap gap-2 mb-3" role="tablist" aria-label="Saring notifikasi">
        <button type="button" class="btn btn-sm btn-coop-primary" data-notif-filter="all" aria-selected="true">
            Semua
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-notif-filter="unread" aria-selected="false">
            Belum Dibaca
        </button>

        @if ($isPenjualContext)
            <button type="button" class="btn btn-sm btn-outline-secondary" data-notif-filter="pesanan" aria-selected="false">
                Pesanan Masuk
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-notif-filter="rating" aria-selected="false">
                Rating & Ulasan
            </button>
        @else
            <button type="button" class="btn btn-sm btn-outline-secondary" data-notif-filter="pesanan" aria-selected="false">
                Pesanan Baru
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-notif-filter="diproses" aria-selected="false">
                Diproses
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary" data-notif-filter="siap" aria-selected="false">
                Siap
            </button>
        @endif
    </div>

    <!-- Daftar Notifikasi -->
    <div class="d-flex flex-column gap-2" data-notif-list>
        @forelse ($notifications as $notif)
            @php
                $statusBadgeClass = match ($notif->order_status) {
                    'pesanan' => 'bg-warning text-dark',
                    'diproses' => 'bg-info text-dark',
                    'siap' => 'bg-success text-white',
                    'rating' => 'bg-primary text-white',
                    default => 'bg-secondary text-white',
                };
            @endphp
            <div
                class="p-3 rounded border d-flex flex-wrap justify-content-between align-items-start gap-2 {{ $notif->is_read ? 'bg-body-tertiary' : 'bg-warning-subtle border-warning' }}"
                data-notif-item="true"
                data-notif-id="{{ $notif->id }}"
                data-notif-status="{{ $notif->order_status }}"
                data-notif-read="{{ $notif->is_read ? '1' : '0' }}"
            >
                <div class="flex-grow-1" style="min-width: 220px;">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge {{ $statusBadgeClass }}">
                            {{ $notif->order_status === 'rating' ? '★ ' . $notif->statusLabel() : $notif->statusLabel() }}
                        </span>
                        @if (! $notif->is_read)
                            <span class="badge bg-danger">Baru</span>
                        @endif
                        <span class="fw-bold small">{{ $notif->title }}</span>
                    </div>
                    <p class="small mb-1 text-body">{{ $notif->message }}</p>
                    <div class="small text-muted-coop tabular-nums">
                        {{ $notif->created_at?->format('d M Y, H:i') }}
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if (! $notif->is_read)
                        <form action="{{ route('notifications.read', $notif) }}" method="POST" class="d-inline m-0" data-notif-mark-one>
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                Tandai Dibaca
                            </button>
                        </form>
                    @endif
                    <form action="{{ route('notifications.read', $notif) }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-coop-primary">
                            {{ $notif->order_status === 'rating' ? 'Lihat Ulasan' : 'Buka Pesanan' }}
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-4 rounded bg-body-tertiary border text-center small text-muted-coop" data-notif-empty>
                {{ $isPenjualContext
                    ? 'Belum ada notifikasi pesanan masuk maupun rating pembeli saat ini.'
                    : 'Belum ada notifikasi proses pesanan saat ini.' }}
            </div>
        @endforelse
    </div>

    <div class="p-3 rounded bg-body-tertiary border text-center small text-muted-coop d-none mt-2" data-notif-filter-empty>
        Tidak ada notifikasi yang sesuai dengan filter yang dipilih.
    </div>
</section>

@once
@push('scripts')
<script>
    (function () {
        var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function badgeClassForStatus(status) {
            if (status === 'pesanan') return 'bg-warning text-dark';
            if (status === 'diproses') return 'bg-info text-dark';
            if (status === 'siap') return 'bg-success text-white';
            if (status === 'rating') return 'bg-primary text-white';
            return 'bg-secondary text-white';
        }

        document.querySelectorAll('[data-notif-panel="true"]').forEach(function (panel) {
            var pollUrl = panel.getAttribute('data-poll-url');
            var readAllUrl = panel.getAttribute('data-read-all-url');
            var context = panel.getAttribute('data-notif-context') || 'pembeli';
            var isPenjual = context === 'penjual';
            var listEl = panel.querySelector('[data-notif-list]');
            var unreadBadge = panel.querySelector('[data-notif-unread-badge]');
            var readAllBtn = panel.querySelector('[data-notif-read-all-btn]');
            var readAllForm = panel.querySelector('[data-notif-read-all-form]');
            var refreshBtn = panel.querySelector('[data-notif-refresh]');
            var filterEmptyEl = panel.querySelector('[data-notif-filter-empty]');
            var filterBtns = Array.prototype.slice.call(panel.querySelectorAll('[data-notif-filter]'));
            var currentFilter = 'all';

            function applyFilter() {
                var items = Array.prototype.slice.call(panel.querySelectorAll('[data-notif-item="true"]'));
                var visible = 0;

                items.forEach(function (item) {
                    var status = item.getAttribute('data-notif-status') || '';
                    var isRead = item.getAttribute('data-notif-read') === '1';
                    var show = currentFilter === 'all'
                        || (currentFilter === 'unread' && !isRead)
                        || status === currentFilter;
                    item.classList.toggle('d-none', !show);
                    if (show) visible += 1;
                });

                if (filterEmptyEl) {
                    filterEmptyEl.classList.toggle('d-none', !(items.length > 0 && visible === 0));
                }
            }

            function updateUnreadUI(count) {
                var num = parseInt(count || 0, 10);
                if (unreadBadge) {
                    unreadBadge.textContent = num + ' Belum Dibaca';
                    unreadBadge.className = 'badge tabular-nums ' + (num > 0 ? 'bg-danger' : 'bg-secondary');
                }
                if (readAllBtn) {
                    readAllBtn.disabled = num === 0;
                }
                var navBadge = document.querySelector('[data-nav-notif-badge="' + context + '"]');
                if (navBadge) {
                    navBadge.textContent = String(num);
                    navBadge.classList.toggle('d-none', num === 0);
                }
            }

            function renderNotifications(data) {
                if (!listEl || !data) return;

                updateUnreadUI(data.unread_count || 0);

                // Perbarui angka statistik status di dashboard bila tersedia
                if (data.status_counts) {
                    ['pesanan', 'diproses', 'siap'].forEach(function (key) {
                        var statEl = document.querySelector('[data-live-stat="' + key + '"]');
                        if (statEl && typeof data.status_counts[key] !== 'undefined') {
                            var suffix = statEl.getAttribute('data-live-suffix') || '';
                            statEl.textContent = String(data.status_counts[key]) + suffix;
                        }
                    });
                }

                var items = Array.isArray(data.notifications) ? data.notifications : [];
                if (items.length === 0) {
                    var emptyText = isPenjual
                        ? 'Belum ada notifikasi pesanan masuk maupun rating pembeli saat ini.'
                        : 'Belum ada notifikasi proses pesanan saat ini.';
                    listEl.innerHTML = '<div class="p-4 rounded bg-body-tertiary border text-center small text-muted-coop" data-notif-empty>' + emptyText + '</div>';
                    if (filterEmptyEl) filterEmptyEl.classList.add('d-none');
                    return;
                }

                var html = items.map(function (n) {
                    var rowClass = n.is_read
                        ? 'bg-body-tertiary'
                        : 'bg-warning-subtle border-warning';
                    var newBadge = n.is_read ? '' : '<span class="badge bg-danger">Baru</span>';
                    var badgeLabel = n.order_status === 'rating' ? ('★ ' + n.status_label) : n.status_label;
                    var actionLabel = n.order_status === 'rating' ? 'Lihat Ulasan' : 'Buka Pesanan';
                    var markBtn = n.is_read
                        ? ''
                        : '<form action="' + escapeHtml(n.read_url) + '" method="POST" class="d-inline m-0" data-notif-mark-one><input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '"><button type="submit" class="btn btn-sm btn-outline-secondary">Tandai Dibaca</button></form>';

                    return ''
                        + '<div class="p-3 rounded border d-flex flex-wrap justify-content-between align-items-start gap-2 ' + rowClass + '" data-notif-item="true" data-notif-id="' + n.id + '" data-notif-status="' + escapeHtml(n.order_status) + '" data-notif-read="' + (n.is_read ? '1' : '0') + '">'
                        + '  <div class="flex-grow-1" style="min-width: 220px;">'
                        + '    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">'
                        + '      <span class="badge ' + badgeClassForStatus(n.order_status) + '">' + escapeHtml(badgeLabel) + '</span>'
                        + '      ' + newBadge
                        + '      <span class="fw-bold small">' + escapeHtml(n.title) + '</span>'
                        + '    </div>'
                        + '    <p class="small mb-1 text-body">' + escapeHtml(n.message) + '</p>'
                        + '    <div class="small text-muted-coop tabular-nums">' + escapeHtml(n.created_at_formatted) + '</div>'
                        + '  </div>'
                        + '  <div class="d-flex flex-wrap align-items-center gap-2">'
                        + '    ' + markBtn
                        + '    <form action="' + escapeHtml(n.read_url) + '" method="POST" class="d-inline m-0"><input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '"><button type="submit" class="btn btn-sm btn-coop-primary">' + actionLabel + '</button></form>'
                        + '  </div>'
                        + '</div>';
                }).join('');

                listEl.innerHTML = html;
                bindSingleReadHandlers();
                applyFilter();
            }

            function pollNow() {
                if (!pollUrl) return;
                fetch(pollUrl, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                })
                .then(function (res) {
                    return res.ok ? res.json() : null;
                })
                .then(function (data) {
                    if (data) {
                        renderNotifications(data);
                    }
                })
                .catch(function () {
                    // Abaikan gangguan jaringan sementara dan coba lagi pada siklus polling berikutnya
                });
            }

            function bindSingleReadHandlers() {
                panel.querySelectorAll('[data-notif-mark-one]').forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        event.preventDefault();
                        fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            credentials: 'same-origin'
                        })
                        .then(function () {
                            pollNow();
                        });
                    });
                });
            }

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    currentFilter = btn.getAttribute('data-notif-filter') || 'all';
                    filterBtns.forEach(function (b) {
                        var active = b === btn;
                        b.className = 'btn btn-sm ' + (active ? 'btn-coop-primary' : 'btn-outline-secondary');
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    applyFilter();
                });
            });

            if (refreshBtn) {
                refreshBtn.addEventListener('click', function () {
                    pollNow();
                });
            }

            if (readAllForm && readAllUrl) {
                readAllForm.addEventListener('submit', function (event) {
                    event.preventDefault();
                    var body = new FormData(readAllForm);
                    fetch(readAllUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: body,
                        credentials: 'same-origin'
                    })
                    .then(function () {
                        pollNow();
                    });
                });
            }

            bindSingleReadHandlers();
            applyFilter();

            // Polling otomatis setiap 12 detik agar notifikasi langsung tampil interaktif
            window.setInterval(pollNow, 12000);
        });
    })();
</script>
@endpush
@endonce
