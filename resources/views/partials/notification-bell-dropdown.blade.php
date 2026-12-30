@php
    $notifUser = auth()->user();
    $notifContext = $notifUser && $notifUser->isPenjual()
        ? \App\Models\OrderNotification::CONTEXT_PENJUAL
        : \App\Models\OrderNotification::CONTEXT_PEMBELI;
    $isPenjualContext = $notifContext === \App\Models\OrderNotification::CONTEXT_PENJUAL;
    $headerNotifications = $notifUser
        ? \App\Models\OrderNotification::recentForUser($notifUser, $notifContext, 15)
        : collect();
    $headerUnreadCount = $notifUser
        ? \App\Models\OrderNotification::unreadCountForUser($notifUser, $notifContext)
        : 0;
    $bellDropdownId = 'headerNotifBell_' . $notifContext;
    $allOrdersUrl = $isPenjualContext ? route('penjual.orders.index') : route('pembeli.orders.index');
@endphp

<div
    class="dropdown notif-bell-dropdown order-1 order-xl-2 ms-auto ms-xl-2 me-2 me-xl-2"
    id="{{ $bellDropdownId }}"
    data-notif-panel="true"
    data-notif-context="{{ $notifContext }}"
    data-poll-url="{{ route('notifications.poll', ['context' => $notifContext]) }}"
    data-read-all-url="{{ route('notifications.read-all') }}"
    data-initial-unread="{{ $headerUnreadCount }}"
>
    <button
        type="button"
        class="notif-bell-btn"
        id="{{ $bellDropdownId }}_btn"
        data-bs-toggle="dropdown"
        data-bs-auto-close="outside"
        aria-expanded="false"
        aria-label="{{ $headerUnreadCount > 0 ? 'Buka notifikasi (' . $headerUnreadCount . ' belum dibaca)' : 'Buka notifikasi' }}"
        title="{{ $isPenjualContext ? 'Notifikasi Pesanan & Rating' : 'Notifikasi Pesanan Saya' }}"
        data-bell-trigger
    >
        <svg class="notif-bell-svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span
            class="notif-bell-dot {{ $headerUnreadCount > 0 ? '' : 'd-none' }}"
            data-bell-dot
            aria-hidden="true"
        ></span>
    </button>

    <div
        class="dropdown-menu dropdown-menu-end notif-dropdown-menu p-0"
        aria-labelledby="{{ $bellDropdownId }}_btn"
    >
        <div class="notif-dropdown-accent" aria-hidden="true"></div>

        <!-- Header Dropdown Notifikasi -->
        <div class="notif-dropdown-header">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div class="min-w-0">
                    <div class="fw-bold small lh-sm text-body">
                        {{ $isPenjualContext ? 'Notifikasi Pesanan Masuk & Rating Pembeli' : 'Notifikasi Proses Pesanan Saya' }}
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-1">
                        <span
                            class="badge {{ $headerUnreadCount > 0 ? 'bg-danger' : 'bg-secondary-subtle text-secondary-emphasis' }} tabular-nums"
                            style="font-size: 0.68rem;"
                            data-notif-unread-badge
                        >
                            {{ $headerUnreadCount > 0 ? $headerUnreadCount . ' Belum Dibaca' : 'Semua Dibaca' }}
                        </span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                    <button
                        type="button"
                        class="notif-icon-action"
                        data-notif-refresh
                        title="Segarkan notifikasi"
                        aria-label="Segarkan notifikasi"
                    >
                        <svg class="notif-refresh-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="23 4 23 10 17 10"/>
                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                        </svg>
                    </button>

                    <form action="{{ route('notifications.read-all') }}" method="POST" class="d-inline m-0" data-notif-read-all-form>
                        @csrf
                        <input type="hidden" name="context" value="{{ $notifContext }}">
                        <button
                            type="submit"
                            class="notif-mark-all-btn"
                            data-notif-read-all-btn
                            {{ $headerUnreadCount === 0 ? 'disabled' : '' }}
                        >
                            Tandai semua
                        </button>
                    </form>
                </div>
            </div>

            <!-- Filter Tab Ringkas Sesuai Peran -->
            <div class="notif-filter-strip" role="tablist" aria-label="Saring notifikasi">
                <button type="button" class="notif-filter-pill is-active" data-notif-filter="all" aria-selected="true">
                    Semua
                </button>
                <button type="button" class="notif-filter-pill" data-notif-filter="unread" aria-selected="false">
                    Belum Dibaca
                </button>

                @if ($isPenjualContext)
                    <button type="button" class="notif-filter-pill" data-notif-filter="pesanan" aria-selected="false">
                        Pesanan Masuk
                    </button>
                    <button type="button" class="notif-filter-pill" data-notif-filter="rating" aria-selected="false">
                        Rating
                    </button>
                @else
                    <button type="button" class="notif-filter-pill" data-notif-filter="pesanan" aria-selected="false">
                        Pesanan Baru
                    </button>
                    <button type="button" class="notif-filter-pill" data-notif-filter="diproses" aria-selected="false">
                        Diproses
                    </button>
                    <button type="button" class="notif-filter-pill" data-notif-filter="siap" aria-selected="false">
                        Siap
                    </button>
                @endif
            </div>
        </div>

        <!-- Daftar Notifikasi Gulir -->
        <div class="notif-feed-scroll" data-notif-list>
            @forelse ($headerNotifications as $notif)
                @php
                    $statusIconClass = match ($notif->order_status) {
                        'pesanan' => 'is-amber',
                        'diproses' => 'is-sky',
                        'siap' => 'is-green',
                        'rating' => 'is-gold',
                        default => 'is-muted',
                    };
                    $statusBadgeClass = match ($notif->order_status) {
                        'pesanan' => 'bg-warning-subtle text-warning-emphasis',
                        'diproses' => 'bg-info-subtle text-info-emphasis',
                        'siap' => 'bg-success-subtle text-success-emphasis',
                        'rating' => 'bg-primary-subtle text-primary-emphasis',
                        default => 'bg-secondary-subtle text-secondary-emphasis',
                    };
                @endphp
                <div
                    class="notif-feed-item {{ $notif->is_read ? 'is-read' : 'is-unread' }}"
                    data-notif-item="true"
                    data-notif-id="{{ $notif->id }}"
                    data-notif-status="{{ $notif->order_status }}"
                    data-notif-read="{{ $notif->is_read ? '1' : '0' }}"
                >
                    <span class="notif-item-icon {{ $statusIconClass }}" aria-hidden="true">
                        @if ($notif->order_status === 'rating')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        @elseif ($notif->order_status === 'siap')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        @elseif ($notif->order_status === 'diproses')
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <polyline points="12 7 12 12 15 14"/>
                            </svg>
                        @else
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                                <path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                        @endif
                    </span>

                    <div class="notif-item-body">
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                            <span class="badge {{ $statusBadgeClass }}" style="font-size: 0.66rem;">
                                {{ $notif->order_status === 'rating' ? '★ ' . $notif->statusLabel() : $notif->statusLabel() }}
                            </span>
                            @if (! $notif->is_read)
                                <span class="notif-item-unread-dot" title="Belum dibaca" aria-label="Belum dibaca"></span>
                            @endif
                        </div>

                        <div class="notif-item-title">{{ $notif->title }}</div>
                        <p class="notif-item-msg mb-2">{{ $notif->message }}</p>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span class="notif-item-time tabular-nums">
                                {{ $notif->created_at?->format('d M Y, H:i') }}
                            </span>

                            <div class="d-flex align-items-center gap-1">
                                @if (! $notif->is_read)
                                    <form action="{{ route('notifications.read', $notif) }}" method="POST" class="d-inline m-0" data-notif-mark-one>
                                        @csrf
                                        <button type="submit" class="notif-item-ghost-btn" title="Tandai sudah dibaca">
                                            Dibaca
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('notifications.read', $notif) }}" method="POST" class="d-inline m-0">
                                    @csrf
                                    <button type="submit" class="notif-item-open-btn">
                                        {{ $notif->order_status === 'rating' ? 'Lihat Ulasan' : 'Buka' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="notif-empty-state" data-notif-empty>
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="mb-2 opacity-50" aria-hidden="true">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <div class="fw-semibold small text-body mb-1">Belum ada notifikasi</div>
                    <div class="small text-muted-coop">
                        {{ $isPenjualContext
                            ? 'Pesanan baru masuk dan rating pembeli akan muncul di sini.'
                            : 'Pembaruan status pesanan Anda akan muncul otomatis di sini.' }}
                    </div>
                </div>
            @endforelse
        </div>

        <div class="notif-empty-state d-none" data-notif-filter-empty>
            <div class="small text-muted-coop">Tidak ada notifikasi pada kategori ini.</div>
        </div>

        <!-- Footer Dropdown -->
        <div class="notif-dropdown-footer">
            <span class="d-inline-flex align-items-center gap-1 text-muted-coop" style="font-size: 0.72rem;">
                <span class="notif-live-dot" aria-hidden="true"></span>
                Pembaruan otomatis
            </span>
            <a href="{{ $allOrdersUrl }}" class="small fw-semibold text-decoration-none">
                {{ $isPenjualContext ? 'Semua Pesanan Online' : 'Semua Pesanan Saya' }} &rarr;
            </a>
        </div>
    </div>
</div>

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

        function iconClassForStatus(status) {
            if (status === 'pesanan') return 'is-amber';
            if (status === 'diproses') return 'is-sky';
            if (status === 'siap') return 'is-green';
            if (status === 'rating') return 'is-gold';
            return 'is-muted';
        }

        function badgeClassForStatus(status) {
            if (status === 'pesanan') return 'bg-warning-subtle text-warning-emphasis';
            if (status === 'diproses') return 'bg-info-subtle text-info-emphasis';
            if (status === 'siap') return 'bg-success-subtle text-success-emphasis';
            if (status === 'rating') return 'bg-primary-subtle text-primary-emphasis';
            return 'bg-secondary-subtle text-secondary-emphasis';
        }

        function svgForStatus(status) {
            if (status === 'rating') {
                return '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>';
            }
            if (status === 'siap') {
                return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
            }
            if (status === 'diproses') {
                return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>';
            }
            return '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>';
        }

        document.querySelectorAll('[data-notif-panel="true"]').forEach(function (panel) {
            var pollUrl = panel.getAttribute('data-poll-url');
            var readAllUrl = panel.getAttribute('data-read-all-url');
            var context = panel.getAttribute('data-notif-context') || 'pembeli';
            var isPenjual = context === 'penjual';
            var bellTrigger = panel.querySelector('[data-bell-trigger]');
            var bellSvg = panel.querySelector('.notif-bell-svg');
            var bellDot = panel.querySelector('[data-bell-dot]');
            var listEl = panel.querySelector('[data-notif-list]');
            var unreadBadge = panel.querySelector('[data-notif-unread-badge]');
            var readAllBtn = panel.querySelector('[data-notif-read-all-btn]');
            var readAllForm = panel.querySelector('[data-notif-read-all-form]');
            var refreshBtn = panel.querySelector('[data-notif-refresh]');
            var filterEmptyEl = panel.querySelector('[data-notif-filter-empty]');
            var filterBtns = Array.prototype.slice.call(panel.querySelectorAll('[data-notif-filter]'));
            var currentFilter = 'all';
            var previousUnread = parseInt(panel.getAttribute('data-initial-unread') || '0', 10);

            function ringBell() {
                if (!bellSvg) return;
                bellSvg.classList.remove('is-ringing');
                void bellSvg.offsetWidth;
                bellSvg.classList.add('is-ringing');
            }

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
                if (num > previousUnread) {
                    ringBell();
                }
                previousUnread = num;

                if (bellDot) {
                    bellDot.classList.toggle('d-none', num === 0);
                }
                if (bellTrigger) {
                    bellTrigger.setAttribute('aria-label', num > 0 ? ('Buka notifikasi (' + num + ' belum dibaca)') : 'Buka notifikasi');
                }
                if (unreadBadge) {
                    unreadBadge.textContent = num > 0 ? (num + ' Belum Dibaca') : 'Semua Dibaca';
                    unreadBadge.className = 'badge tabular-nums ' + (num > 0 ? 'bg-danger' : 'bg-secondary-subtle text-secondary-emphasis');
                }
                if (readAllBtn) {
                    readAllBtn.disabled = num === 0;
                }
            }

            function renderNotifications(data) {
                if (!listEl || !data) return;

                updateUnreadUI(data.unread_count || 0);

                // Sinkronkan kartu statistik di halaman dashboard bila sedang dibuka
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
                    var emptyDesc = isPenjual
                        ? 'Pesanan baru masuk dan rating pembeli akan muncul di sini.'
                        : 'Pembaruan status pesanan Anda akan muncul otomatis di sini.';
                    listEl.innerHTML = ''
                        + '<div class="notif-empty-state" data-notif-empty>'
                        + '  <div class="fw-semibold small text-body mb-1">Belum ada notifikasi</div>'
                        + '  <div class="small text-muted-coop">' + emptyDesc + '</div>'
                        + '</div>';
                    if (filterEmptyEl) filterEmptyEl.classList.add('d-none');
                    return;
                }

                var html = items.map(function (n) {
                    var stateClass = n.is_read ? 'is-read' : 'is-unread';
                    var badgeLabel = n.order_status === 'rating' ? ('★ ' + n.status_label) : n.status_label;
                    var actionLabel = n.order_status === 'rating' ? 'Lihat Ulasan' : 'Buka';
                    var unreadDot = n.is_read ? '' : '<span class="notif-item-unread-dot" title="Belum dibaca" aria-label="Belum dibaca"></span>';
                    var markBtn = n.is_read
                        ? ''
                        : '<form action="' + escapeHtml(n.read_url) + '" method="POST" class="d-inline m-0" data-notif-mark-one><input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '"><button type="submit" class="notif-item-ghost-btn" title="Tandai sudah dibaca">Dibaca</button></form>';

                    return ''
                        + '<div class="notif-feed-item ' + stateClass + '" data-notif-item="true" data-notif-id="' + n.id + '" data-notif-status="' + escapeHtml(n.order_status) + '" data-notif-read="' + (n.is_read ? '1' : '0') + '">'
                        + '  <span class="notif-item-icon ' + iconClassForStatus(n.order_status) + '" aria-hidden="true">' + svgForStatus(n.order_status) + '</span>'
                        + '  <div class="notif-item-body">'
                        + '    <div class="d-flex align-items-center justify-content-between gap-2 mb-1">'
                        + '      <span class="badge ' + badgeClassForStatus(n.order_status) + '" style="font-size: 0.66rem;">' + escapeHtml(badgeLabel) + '</span>'
                        + '      ' + unreadDot
                        + '    </div>'
                        + '    <div class="notif-item-title">' + escapeHtml(n.title) + '</div>'
                        + '    <p class="notif-item-msg mb-2">' + escapeHtml(n.message) + '</p>'
                        + '    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">'
                        + '      <span class="notif-item-time tabular-nums">' + escapeHtml(n.created_at_formatted) + '</span>'
                        + '      <div class="d-flex align-items-center gap-1">'
                        + '        ' + markBtn
                        + '        <form action="' + escapeHtml(n.read_url) + '" method="POST" class="d-inline m-0"><input type="hidden" name="_token" value="' + escapeHtml(csrfToken) + '"><button type="submit" class="notif-item-open-btn">' + actionLabel + '</button></form>'
                        + '      </div>'
                        + '    </div>'
                        + '  </div>'
                        + '</div>';
                }).join('');

                listEl.innerHTML = html;
                bindSingleReadHandlers();
                applyFilter();
            }

            function pollNow(showSpin) {
                if (!pollUrl) return;
                if (showSpin && refreshBtn) {
                    refreshBtn.classList.add('is-spinning');
                }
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
                })
                .finally(function () {
                    if (refreshBtn) {
                        window.setTimeout(function () {
                            refreshBtn.classList.remove('is-spinning');
                        }, 300);
                    }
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
                            pollNow(false);
                        });
                    });
                });
            }

            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    currentFilter = btn.getAttribute('data-notif-filter') || 'all';
                    filterBtns.forEach(function (b) {
                        var active = b === btn;
                        b.classList.toggle('is-active', active);
                        b.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    applyFilter();
                });
            });

            if (refreshBtn) {
                refreshBtn.addEventListener('click', function () {
                    pollNow(true);
                });
            }

            if (readAllForm && readAllUrl) {
                readAllForm.addEventListener('submit', function (event) {
                    event.preventDefault();
                    fetch(readAllUrl, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({ context: context })
                    })
                    .then(function () {
                        pollNow(false);
                    });
                });
            }

            // Segarkan otomatis saat lonceng diklik untuk membuka dropdown
            panel.addEventListener('show.bs.dropdown', function () {
                pollNow(false);
            });

            bindSingleReadHandlers();

            // Polling otomatis setiap 12 detik ketika tab aktif
            window.setInterval(function () {
                if (document.visibilityState === 'visible') {
                    pollNow(false);
                }
            }, 12000);
        });
    })();
</script>
@endpush
@endonce
