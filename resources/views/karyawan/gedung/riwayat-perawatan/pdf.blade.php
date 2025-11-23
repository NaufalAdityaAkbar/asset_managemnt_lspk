<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Perawatan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #1f2937;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            color: #6b7280;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .summary-card {
            padding: 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            text-align: center;
        }
        .summary-card h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #6b7280;
            font-weight: bold;
        }
        .summary-card .number {
            font-size: 28px;
            font-weight: bold;
            color: #1f2937;
        }
        .item {
            page-break-inside: avoid;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        .item:last-child {
            border-bottom: none;
        }
        .item-header {
            margin-bottom: 15px;
        }
        .item-title {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 5px;
        }
        .item-status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 10px;
        }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        .status-proses { background-color: #bfdbfe; color: #1e40af; }
        .status-selesai { background-color: #dcfce7; color: #166534; }

        .item-info {
            font-size: 13px;
            color: #4b5563;
            margin-bottom: 10px;
        }
        .item-info strong { color: #1f2937; }
        .tindakan-lanjut {
            margin-top: 15px;
            padding: 12px;
            background-color: #f9fafb;
            border-left: 4px solid #3b82f6;
            border-radius: 4px;
        }
        .tindakan-title {
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 8px;
            font-size: 13px;
        }
        .tindakan-detail {
            font-size: 12px;
            color: #4b5563;
            margin-bottom: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #f3f4f6;
            padding: 12px;
            text-align: left;
            font-weight: bold;
            border-bottom: 2px solid #d1d5db;
            font-size: 12px;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 12px;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <h1>📋 Riwayat Perawatan Aset</h1>
    <p class="subtitle">History lengkap perawatan aset dan tindakan lanjutan</p>

    <!-- Summary -->
    <div class="summary">
        <div class="summary-card">
            <h3>Total</h3>
            <div class="number">{{ $summary['total'] }}</div>
        </div>
        <div class="summary-card">
            <h3>Selesai</h3>
            <div class="number" style="color: #16a34a;">{{ $summary['selesai'] }}</div>
        </div>
        <div class="summary-card">
            <h3>Proses</h3>
            <div class="number" style="color: #2563eb;">{{ $summary['proses'] }}</div>
        </div>
        <div class="summary-card">
            <h3>Pending</h3>
            <div class="number" style="color: #d97706;">{{ $summary['pending'] }}</div>
        </div>
    </div>

    <!-- Detail Riwayat -->
    @if($riwayat->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Aktivitas</th>
                    <th>Aset</th>
                    <th>Status</th>
                    <th>Jadwal</th>
                    <th>Progress</th>
                </tr>
            </thead>
            <tbody>
                @foreach($riwayat as $item)
                    <tr>
                        <td>{{ $item->aktivitasPerawatan->aktivitas_1 }}</td>
                        <td>{{ $item->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A' }}</td>
                        <td>
                            <span class="item-status status-{{ $item->status }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>{{ $item->tanggal_jadwal->format('d M Y') }}</td>
                        <td>{{ $item->persentase_selesai }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Detail Items -->
        @foreach($riwayat as $item)
            <div class="item">
                <div class="item-header">
                    <div class="item-title">
                        {{ $item->aktivitasPerawatan->aktivitas_1 }}
                        <span class="item-status status-{{ $item->status }}">{{ ucfirst($item->status) }}</span>
                    </div>
                </div>

                <div class="item-info">
                    <strong>🏢 Aset:</strong> {{ $item->aktivitasPerawatan->asetGedung->nama_aset ?? 'N/A' }} <br>
                    <strong>📍 Lokasi:</strong> {{ $item->aktivitasPerawatan->asetGedung->lokasi_aset ?? '-' }} <br>
                    <strong>📅 Jadwal:</strong> {{ $item->tanggal_jadwal->format('d M Y') }} <br>
                    <strong>⏰ Jatuh Tempo:</strong> {{ $item->tanggal_jatuh_tempo->format('d M Y') }} <br>
                    <strong>✅ Progress:</strong> {{ $item->persentase_selesai }}%
                    @if($item->tanggal_selesai)
                        <br><strong>🏁 Selesai:</strong> {{ $item->tanggal_selesai->format('d M Y H:i') }}
                    @endif
                </div>

                @if($item->catatan)
                    <div class="item-info" style="margin-top: 10px;">
                        <strong>📝 Catatan:</strong> {{ $item->catatan }}
                    </div>
                @endif

                @if($item->tindakLanjuts->count() > 0)
                    <div style="margin-top: 15px;">
                        <strong>Tindakan Lanjutan:</strong>
                        @foreach($item->tindakLanjuts as $tindakan)
                            <div class="tindakan-lanjut">
                                <div class="tindakan-title">{{ $tindakan->jenis_perbaikan }}</div>
                                <div class="tindakan-detail">
                                    <strong>👤 Vendor:</strong> {{ $tindakan->vendor }}
                                </div>
                                @if($tindakan->biaya)
                                    <div class="tindakan-detail">
                                        <strong>💰 Biaya:</strong> Rp {{ number_format($tindakan->biaya, 0, ',', '.') }}
                                    </div>
                                @endif
                                <div class="tindakan-detail">
                                    <strong>Status:</strong> <span class="item-status status-{{ $tindakan->status }}">{{ ucfirst($tindakan->status) }}</span>
                                </div>
                                @if($tindakan->catatan)
                                    <div class="tindakan-detail">
                                        <strong>📌 Catatan:</strong> {{ substr($tindakan->catatan, 0, 150) }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    @else
        <div class="empty-state">
            <p>Belum ada riwayat perawatan</p>
        </div>
    @endif

    <p style="margin-top: 40px; text-align: center; color: #9ca3af; font-size: 12px;">
        Laporan ini dibuat pada: {{ date('d M Y H:i') }}
    </p>
</body>
</html>
