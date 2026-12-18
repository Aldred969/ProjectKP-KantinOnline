<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $reportTitle }} | Koperasi UMKM UNSADA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #F1F5F9;
            color: #0F172A;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            font-size: 13px;
        }

        .print-toolbar {
            background-color: #1B365D;
            color: #FFFFFF;
            padding: 0.75rem 1.25rem;
            border-bottom: 3px solid #D97706;
        }

        .print-sheet {
            max-width: 1020px;
            margin: 1.5rem auto 2.5rem;
            background-color: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 10px;
            padding: 2rem 2.25rem;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.08);
        }

        .letterhead {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding-bottom: 1rem;
            margin-bottom: 1.25rem;
            border-bottom: 3px double #1B365D;
        }

        .letterhead img {
            width: 64px;
            height: 64px;
            object-fit: contain;
        }

        .kpi-box {
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 0.75rem 0.9rem;
            background-color: #F8FAFC;
        }

        .table-print th {
            background-color: #1B365D !important;
            color: #FFFFFF !important;
            font-size: 12px;
            font-weight: 600;
            vertical-align: middle;
        }

        .table-print td {
            font-size: 12px;
            vertical-align: middle;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        .signature-box {
            margin-top: 2.5rem;
            width: 280px;
            margin-left: auto;
            text-align: center;
        }

        @media print {
            body {
                background-color: #FFFFFF !important;
                font-size: 11px;
            }

            .no-print {
                display: none !important;
            }

            .print-sheet {
                max-width: 100%;
                margin: 0;
                padding: 0;
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            .table-print th {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .kpi-box {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .page-break-before {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>
    <!-- Toolbar Aksi Cetak (Disembunyikan saat Print) -->
    <div class="print-toolbar no-print">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="fw-bold">Pratinjau Cetak Laporan Rekapitulasi Penjualan</div>
                <div class="small text-white-50">Gunakan tombol Cetak di kanan untuk mencetak ke printer atau menyimpannya sebagai dokumen PDF.</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.dashboard', request()->query()) }}" class="btn btn-sm btn-outline-light px-3">
                    Kembali ke Monitoring
                </a>
                <button type="button" onclick="window.print()" class="btn btn-sm btn-warning text-dark fw-bold px-4">
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>
    </div>

    <div class="print-sheet">
        <!-- Kop Surat Resmi Koperasi UMKM UNSADA -->
        <div class="letterhead">
            <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo Universitas Darma Persada">
            <div class="flex-grow-1">
                <div class="text-uppercase fw-bold" style="font-size: 12px; color: #B45309; letter-spacing: 0.06em;">
                    Unit Koperasi UMKM | Kantin Online Kampus
                </div>
                <h1 class="h4 fw-bold mb-0" style="color: #1B365D;">UNIVERSITAS DARMA PERSADA</h1>
                <div class="small text-muted">
                    Jl. Taman Malaka Selatan No. 8, Pondok Kelapa, Duren Sawit, Jakarta Timur
                </div>
            </div>
            <div class="text-end small">
                <div class="fw-bold text-uppercase" style="color: #1B365D;">Dokumen Rekapitulasi</div>
                <div class="text-muted">Dicetak: {{ $printedAt->format('d M Y, H:i') }} WIB</div>
            </div>
        </div>

        <!-- Judul & Keterangan Filter Laporan -->
        <div class="mb-4">
            <h2 class="h5 fw-bold mb-2">{{ $reportTitle }}</h2>
            <div class="row g-2 small">
                <div class="col-sm-6">
                    <strong>Cakupan Warung:</strong> {{ $selectedBooth ? $selectedBooth->name : 'Seluruh Warung UMKM Terdaftar' }}
                </div>
                <div class="col-sm-6">
                    <strong>Periode Tanggal:</strong>
                    @if ($startDate !== '' || $endDate !== '')
                        {{ $startDate !== '' ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Awal' }}
                        s.d.
                        {{ $endDate !== '' ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Sekarang' }}
                    @else
                        Semua Periode
                    @endif
                </div>
                <div class="col-sm-6">
                    <strong>Jenis Penjualan:</strong>
                    @if ($salesType === 'online')
                        Khusus Penjualan Online (Web)
                    @elseif ($salesType === 'offline')
                        Khusus Penjualan Offline (Manual Warung)
                    @else
                        Gabungan Online & Offline
                    @endif
                </div>
                <div class="col-sm-6">
                    <strong>Filter Status Pesanan Online:</strong>
                    {{ $statusFilter !== '' ? ucfirst($statusFilter) : 'Semua Status (Pesanan / Diproses / Siap)' }}
                </div>
            </div>
        </div>

        <!-- Ringkasan Eksekutif -->
        <div class="row g-3 mb-4 tabular-nums">
            <div class="col-6 col-md-3">
                <div class="kpi-box h-100">
                    <div class="small text-muted">Warung Tercakup</div>
                    <div class="h5 fw-bold mb-0">{{ $totalBooths }} Warung</div>
                    <div class="small text-muted">{{ $openBooths }} buka • {{ $totalProducts }} menu</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-box h-100">
                    <div class="small text-muted">Omzet Online (Web)</div>
                    <div class="h5 fw-bold text-success mb-0">Rp {{ number_format($totalOmzetAll, 0, ',', '.') }}</div>
                    <div class="small text-muted">{{ $totalOrders }} pesanan online</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-box h-100">
                    <div class="small text-muted">Omzet Offline (Manual)</div>
                    <div class="h5 fw-bold text-primary mb-0">Rp {{ number_format($totalOfflineOmzet, 0, ',', '.') }}</div>
                    <div class="small text-muted">{{ $totalOfflineCount }} catatan manual</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="kpi-box h-100">
                    <div class="small text-muted">Total Omzet Gabungan</div>
                    <div class="h5 fw-bold mb-0" style="color: #1B365D;">Rp {{ number_format($totalCombinedOmzet, 0, ',', '.') }}</div>
                    <div class="small text-muted">Sesuai filter aktif</div>
                </div>
            </div>
        </div>

        <!-- Bagian 1: Tabel Rekapitulasi per Warung -->
        <h3 class="h6 fw-bold mb-2">1. Rekapitulasi Penjualan Tiap Warung UMKM</h3>
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm table-print mb-0 tabular-nums">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 36px;">No</th>
                        <th>Nama Warung & Lokasi</th>
                        <th>Pemilik</th>
                        <th class="text-center">Pesanan Online</th>
                        <th class="text-end">Omzet Online</th>
                        <th class="text-center">Cat. Offline</th>
                        <th class="text-end">Omzet Offline</th>
                        <th class="text-end">Total Gabungan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($boothsReport as $idx => $boothRow)
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold">{{ $boothRow->name }}</div>
                                <div class="text-muted">{{ $boothRow->location ?: 'Area Koperasi' }}</div>
                            </td>
                            <td>{{ $boothRow->user->name ?? '-' }}</td>
                            <td class="text-center">
                                {{ $salesType === 'offline' ? 0 : $boothRow->total_orders_count }}
                            </td>
                            <td class="text-end">
                                Rp {{ number_format($boothRow->filtered_online_sum, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                {{ $salesType === 'online' ? 0 : $boothRow->offline_sales_count }}
                            </td>
                            <td class="text-end">
                                Rp {{ number_format($boothRow->filtered_offline_sum, 0, ',', '.') }}
                            </td>
                            <td class="text-end fw-bold">
                                Rp {{ number_format($boothRow->combined_sales_sum, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-3">
                                Tidak ada data warung yang sesuai dengan filter laporan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($boothsReport->isNotEmpty())
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="3" class="text-end">TOTAL KESELURUHAN</td>
                            <td class="text-center">{{ $totalOrders }}</td>
                            <td class="text-end">Rp {{ number_format($totalOmzetAll, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $totalOfflineCount }}</td>
                            <td class="text-end">Rp {{ number_format($totalOfflineOmzet, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($totalCombinedOmzet, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <!-- Bagian 2: Rincian Transaksi Online -->
        @if ($salesType !== 'offline')
            <h3 class="h6 fw-bold mb-2">2. Rincian Transaksi Penjualan Online ({{ $orders->count() }} Pesanan)</h3>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-sm table-print mb-0 tabular-nums">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Tanggal</th>
                            <th>Warung</th>
                            <th>Pembeli</th>
                            <th>Rincian Item</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td class="fw-semibold">{{ $order->order_code }}</td>
                                <td>{{ $order->ordered_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $order->booth->name ?? '-' }}</td>
                                <td>{{ $order->user->name ?? '-' }}</td>
                                <td>
                                    @foreach ($order->details as $d)
                                        <div>{{ $d->product->name ?? 'Produk' }} (x{{ $d->quantity }})</div>
                                    @endforeach
                                </td>
                                <td>{{ $order->statusLabel() }}</td>
                                <td class="text-end fw-semibold">
                                    Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Tidak ada transaksi penjualan online pada periode/filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Bagian 3: Rincian Penjualan Offline -->
        @if ($salesType !== 'online')
            <h3 class="h6 fw-bold mb-2">
                {{ $salesType === 'offline' ? '2.' : '3.' }} Rincian Catatan Penjualan Offline Manual ({{ $offlineSales->count() }} Catatan)
            </h3>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-sm table-print mb-0 tabular-nums">
                    <thead>
                        <tr>
                            <th>Kode Catatan</th>
                            <th>Tanggal Terjual</th>
                            <th>Warung</th>
                            <th>Produk Terjual</th>
                            <th class="text-center">Jumlah</th>
                            <th>Metode Bayar</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($offlineSales as $sale)
                            <tr>
                                <td class="fw-semibold">{{ $sale->sale_code }}</td>
                                <td>{{ $sale->sold_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $sale->booth->name ?? '-' }}</td>
                                <td>{{ $sale->product_name }}</td>
                                <td class="text-center">{{ $sale->quantity }} porsi</td>
                                <td>{{ $sale->paymentMethodLabel() }}</td>
                                <td class="text-end fw-semibold">
                                    Rp {{ number_format((float) $sale->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    Tidak ada catatan penjualan offline pada periode/filter yang dipilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Blok Tanda Tangan Resmi -->
        <div class="signature-box small">
            <div>Jakarta, {{ $printedAt->format('d M Y') }}</div>
            <div class="fw-semibold mb-5">Kepala Koperasi UMKM Universitas Darma Persada</div>
            <div class="border-top pt-2 fw-bold">
                {{ $printedBy->name ?? 'Kepala Koperasi UMKM' }}
            </div>
        </div>
    </div>
</body>
</html>
