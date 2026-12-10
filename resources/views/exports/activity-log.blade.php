<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Pekerjaan Pengguna</title>

    <style>
        @page { margin: 2cm 2.5cm; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
            color: #000;
        }

        .report-title {
            font-size: 13px;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            margin: 14px 0 4px;
        }

        .filter-info {
            font-size: 9px;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            font-size: 9px;
            vertical-align: top;
        }

        .data-table th {
            background-color: #f2f2f2;
            text-align: center;
            text-transform: uppercase;
        }

        .data-table td.center { text-align: center; }
        .data-table td.nowrap { white-space: nowrap; }

        .empty {
            text-align: center;
            padding: 18px;
            font-style: italic;
        }

        .footer {
            margin-top: 18px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>

    @include('pdf.partials.letterhead')

    <p class="report-title">Laporan Pekerjaan Pengguna</p>

    <div class="filter-info">
        <strong>Nama:</strong> {{ auth()->user()?->name }} |
        <strong>Dari Tanggal:</strong> {{ \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') }} |
        <strong>Sampai Tanggal:</strong> {{ \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y') }} |
        <strong>Dicetak:</strong> {{ \App\Support\Wib::now()->format('d/m/Y H:i') }} WIB
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 95px;">Waktu</th>
                <th style="width: 70px;">Event</th>
                <th>Deskripsi</th>
                <th style="width: 90px;">Subjek</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($activities as $index => $activity)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="nowrap">{{ $activity->created_at?->copy()->timezone(\App\Support\Wib::TIMEZONE)->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ \App\Livewire\UserActivityLog::eventLabel($activity->event) }}</td>
                    <td>{{ \App\Livewire\UserActivityLog::descriptionLabel($activity) }}</td>
                    <td>{{ $activity->subject_type ? class_basename($activity->subject_type) : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">Tidak ada aktivitas pada rentang tanggal tersebut.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">Dicetak dari aplikasi Aseta.</div>

</body>

</html>
