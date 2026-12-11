<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Registrasi - {{ $eventName }}</title>
    <style>
        :root {
            --ink: #111827;
            --muted: #6b7280;
            --soft: #f9fafb;
            --line: #d1d5db;
            --accent: #1f2937;
            --accent-soft: #e5e7eb;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: var(--ink);
            margin: 32px;
            background: #ffffff;
        }

        .report {
            max-width: 1200px;
            margin: 0 auto;
            border: 1px solid var(--line);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(17, 24, 39, 0.06);
        }

        .header {
            padding: 28px 32px 20px;
            background: linear-gradient(135deg, #f9fafb 0%, #eef2f7 100%);
            border-bottom: 1px solid var(--line);
        }

        .eyebrow {
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 11px;
            font-weight: 700;
            color: var(--muted);
            margin-bottom: 8px;
        }

        h1 {
            margin: 0;
            font-size: 30px;
            line-height: 1.2;
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 16px;
            font-size: 13px;
            color: var(--muted);
        }

        .meta strong {
            color: var(--ink);
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            padding: 22px 32px;
            background: #ffffff;
            border-bottom: 1px solid var(--line);
        }

        .card {
            border: 1px solid var(--line);
            border-radius: 12px;
            background: var(--soft);
            padding: 14px 16px;
        }

        .card-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .card-value {
            font-size: 26px;
            font-weight: 700;
            line-height: 1;
        }

        .content {
            padding: 24px 32px 32px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        thead th {
            background: var(--accent-soft);
            color: var(--ink);
            text-transform: uppercase;
            letter-spacing: 0.03em;
            font-size: 11px;
            padding: 10px 8px;
            border: 1px solid var(--line);
            text-align: left;
        }

        tbody td {
            padding: 10px 8px;
            border: 1px solid var(--line);
            vertical-align: top;
            word-break: break-word;
        }

        tbody tr:nth-child(even) {
            background: #fafafa;
        }

        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: #e5e7eb;
            color: #374151;
        }

        .status.pending { background: #fef3c7; color: #92400e; }
        .status.verified { background: #dbeafe; color: #1d4ed8; }
        .status.confirmed { background: #dcfce7; color: #166534; }
        .status.cancelled { background: #fee2e2; color: #991b1b; }

        .empty {
            text-align: center;
            padding: 20px;
            color: var(--muted);
        }

        .print-bar {
            margin-top: 20px;
            text-align: right;
        }

        .footer-note {
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            gap: 20px;
            font-size: 12px;
            color: var(--muted);
        }

        .signature-box {
            min-width: 220px;
            border-top: 1px solid var(--ink);
            padding-top: 10px;
            text-align: center;
            font-weight: 700;
            color: var(--ink);
        }

        button {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        @media print {
            body {
                margin: 0;
                background: #fff;
            }
            .report {
                box-shadow: none;
                border: none;
            }
            .print-bar {
                display: none;
            }
        }
    </style>
</head>
<body>
    @php
        $statusCounts = $registrations->groupBy('status')->map->count();
        $total = $registrations->count();
    @endphp

    <div class="report">
        <div class="header">
            <div class="eyebrow">Fashion &amp; F&amp;B Festival 2027</div>
            <h1>Laporan Registrasi</h1>
            <div class="meta">
                <div><strong>Event:</strong> {{ $eventName }}</div>
                <div><strong>Dicetak:</strong> {{ $generatedAt }}</div>
                <div><strong>Total Pendaftar:</strong> {{ $total }}</div>
            </div>
        </div>

        <div class="summary">
            <div class="card">
                <div class="card-label">Total</div>
                <div class="card-value">{{ $total }}</div>
            </div>
            <div class="card">
                <div class="card-label">Menunggu Verifikasi</div>
                <div class="card-value">{{ $statusCounts->get('pending', 0) }}</div>
            </div>
            <div class="card">
                <div class="card-label">Terverifikasi</div>
                <div class="card-value">{{ $statusCounts->get('verified', 0) }}</div>
            </div>
            <div class="card">
                <div class="card-label">Disetujui / Sudah Bayar</div>
                <div class="card-value">{{ $statusCounts->get('confirmed', 0) }}</div>
            </div>
        </div>

        <div class="content">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Registration Code</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Event</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Waktu Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $index => $registration)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $registration->registration_code }}</td>
                            <td>{{ $registration->name }}</td>
                            <td>{{ $registration->email }}</td>
                            <td>{{ $registration->phone }}</td>
                            <td>{{ $registration->event?->title_id ?? $registration->event?->title_en ?? '-' }}</td>
                            <td>{{ ucfirst($registration->registration_type ?? '-') }}</td>
                            <td>
                                @php
                                    $statusClass = match ($registration->status ?? '') {
                                        'pending' => 'pending',
                                        'verified' => 'verified',
                                        'confirmed' => 'confirmed',
                                        'cancelled' => 'cancelled',
                                        default => 'default',
                                    };
                                @endphp
                                <span class="status {{ $statusClass }}">
                                    @switch($registration->status)
                                        @case('pending') Menunggu Verifikasi @break
                                        @case('verified') Terverifikasi @break
                                        @case('confirmed') Disetujui / Sudah Bayar @break
                                        @case('cancelled') Ditolak @break
                                        @default {{ ucfirst($registration->status ?? '-') }}
                                    @endswitch
                                </span>
                            </td>
                            <td>{{ $registration->created_at?->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty">Tidak ada data registrasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="print-bar">
                <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
            </div>

            <div class="footer-note">
                <div>Disiapkan oleh Admin Fashion &amp; F&amp;B Festival 2027</div>
                <div class="signature-box">Tanda Tangan</div>
            </div>
        </div>
    </div>
</body>
</html>
