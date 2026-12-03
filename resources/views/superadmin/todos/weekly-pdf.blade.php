<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Note Rangkuman To-Do List Mingguan - {{ $weekValue }}</title>
    <style>
        @page {
            margin: 28px 28px 36px 28px;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10.5px;
            line-height: 1.45;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }

        .header-box {
            background-color: #14532d;
            color: #ffffff;
            padding: 16px 18px;
            border-radius: 6px;
            border-bottom: 4px solid #22c55e;
            margin-bottom: 14px;
        }

        .header-tag {
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #bbf7d0;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .header-title {
            font-size: 15px;
            font-weight: bold;
            margin: 0 0 4px 0;
        }

        .header-sub {
            font-size: 10px;
            color: #dcfce7;
            margin: 0;
        }

        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .meta-table td {
            border: 1px solid #d1d5db;
            background-color: #f9fafb;
            padding: 7px 10px;
            font-size: 9.5px;
            vertical-align: top;
        }

        .meta-label {
            font-size: 8px;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: bold;
            display: block;
            margin-bottom: 2px;
        }

        .meta-val {
            font-size: 10.5px;
            font-weight: bold;
            color: #111827;
        }

        .note-card {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            margin-bottom: 14px;
        }

        .note-card-header {
            background-color: #f0fdf4;
            border-bottom: 1px solid #bbf7d0;
            padding: 8px 12px;
            page-break-after: avoid;
        }

        .note-card-header table {
            width: 100%;
            border-collapse: collapse;
        }

        .intern-name {
            font-size: 11.5px;
            font-weight: bold;
            color: #14532d;
        }

        .intern-sub {
            font-size: 9px;
            color: #4b5563;
            margin-top: 1px;
        }

        .intern-badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 8.5px;
            font-weight: bold;
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .intern-badge-warn {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        .entries-table {
            width: 100%;
            border-collapse: collapse;
        }

        .entries-table th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 8.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: left;
            padding: 6px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .entries-table td {
            padding: 7px 10px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
            font-size: 9.8px;
        }

        .entries-table tr {
            page-break-inside: avoid;
        }

        .entries-table tr:last-child td {
            border-bottom: none;
        }

        .row-empty td {
            background-color: #fafafa;
        }

        .day-name {
            font-weight: bold;
            color: #111827;
        }

        .day-date {
            font-size: 8.5px;
            color: #6b7280;
        }

        .todo-text {
            white-space: pre-line;
            color: #1f2937;
            border-left: 2px solid #22c55e;
            padding-left: 8px;
        }

        .empty-dash {
            color: #9ca3af;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer-note {
            margin-top: 10px;
            font-size: 8.5px;
            color: #6b7280;
            text-align: right;
            border-top: 1px solid #e5e7eb;
            padding-top: 6px;
        }

        .print-toolbar {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 14px;
            font-size: 11px;
        }

        .print-btn {
            background-color: #16a34a;
            color: #ffffff;
            border: none;
            padding: 7px 14px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 11px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .back-btn {
            background-color: #e2e8f0;
            color: #334155;
            padding: 7px 14px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 11px;
            text-decoration: none;
            display: inline-block;
            margin-left: 6px;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>
    @if(!empty($isPrintFallback))
        <div class="print-toolbar no-print">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="vertical-align: middle; color: #334155;">
                        <strong>Mode Cetak / Simpan PDF:</strong> Klik tombol di kanan lalu pilih <strong>Save as PDF</strong> pada tujuan printer.
                    </td>
                    <td style="text-align: right; white-space: nowrap;">
                        <button type="button" onclick="window.print()" class="print-btn">Cetak / Simpan PDF</button>
                        <a href="{{ route('superadmin.todos.weekly', array_filter(['week' => $weekValue, 'user_id' => $selectedUser?->id])) }}" class="back-btn">Kembali</a>
                    </td>
                </tr>
            </table>
        </div>
        @if(!empty($autoPrint))
            <script>
                window.addEventListener('load', function () {
                    setTimeout(function () { window.print(); }, 250);
                });
            </script>
        @endif
    @endif
    <div class="header-box">
        <div class="header-tag">Portal Magang BPJS Ketenagakerjaan • Note Mingguan</div>
        <div class="header-title">Rangkuman To-Do List Mingguan</div>
        <p class="header-sub">
            Periode: {{ $periodLabel }} (Senin – Jumat, Minggu ke-{{ $weekNumber }} / {{ $weekYear }})
        </p>
    </div>

    <table class="meta-table">
        <tr>
            <td style="width: 34%;">
                <span class="meta-label">Peserta</span>
                <span class="meta-val">{{ $selectedUser ? $selectedUser->name : 'Semua Peserta (' . $weeklyNotes->count() . ' Orang)' }}</span>
            </td>
            <td style="width: 22%;">
                <span class="meta-label">Total Terisi</span>
                <span class="meta-val">{{ $totalFilled }} / {{ $totalSlots }} hari</span>
            </td>
            <td style="width: 22%;">
                <span class="meta-label">Tidak Mengisi (-)</span>
                <span class="meta-val">{{ $totalMissing }} tanggal</span>
            </td>
            <td style="width: 22%;">
                <span class="meta-label">Dicetak Pada</span>
                <span class="meta-val">{{ now()->locale('id')->translatedFormat('d M Y, H:i') }}</span>
            </td>
        </tr>
    </table>

    @forelse($weeklyNotes as $idx => $note)
        <div class="note-card">
            <div class="note-card-header">
                <table>
                    <tr>
                        <td>
                            <div class="intern-name">
                                {{ $idx + 1 }}. {{ $note['user']->name }}
                                @if(!empty($note['user']->nim))
                                    <span style="font-weight: normal; font-size: 9.5px; color: #4b5563;">({{ $note['user']->nim }})</span>
                                @endif
                            </div>
                            <div class="intern-sub">{{ $note['user']->email }}</div>
                        </td>
                        <td class="text-right" style="vertical-align: middle;">
                            <span class="intern-badge {{ $note['filled_count'] < 5 ? 'intern-badge-warn' : '' }}">
                                {{ $note['filled_count'] }}/5 Hari Terisi
                            </span>
                            <span class="intern-badge" style="margin-left: 4px; background-color: #eff6ff; color: #1d4ed8; border-color: #bfdbfe;">
                                BPU: {{ $note['total_bpu'] }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>

            <table class="entries-table">
                <thead>
                    <tr>
                        <th style="width: 23%;">Hari &amp; Tanggal</th>
                        <th style="width: 67%;">Catatan To-Do List</th>
                        <th style="width: 10%;" class="text-center">BPU</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($note['entries'] as $entry)
                        <tr class="{{ $entry['has_todo'] ? '' : 'row-empty' }}">
                            <td>
                                <div class="day-name">{{ $entry['day_name'] }}</div>
                                <div class="day-date">{{ $entry['short_date'] }}</div>
                            </td>
                            <td>
                                @if($entry['has_todo'])
                                    <div class="todo-text">{{ $entry['summary'] }}</div>
                                @else
                                    <span class="empty-dash">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($entry['has_todo'])
                                    <strong>{{ $entry['bpu'] }}</strong>
                                @else
                                    <span class="empty-dash">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div style="border: 1px dashed #cbd5e1; padding: 24px; text-align: center; color: #6b7280;">
            Tidak ada data peserta magang untuk minggu ini.
        </div>
    @endforelse

    <div class="footer-note">
        Catatan: Tanggal tanpa pengisian To-Do List ditandai dengan simbol "-".
    </div>
</body>
</html>
