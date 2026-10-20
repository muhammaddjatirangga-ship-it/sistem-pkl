<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Data Feature | Sistem Informasi PKL</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 24px;
            font-family: "Segoe UI", Arial, sans-serif;
            color: #1f2937;
            background: #f1f5f9;
        }

        .sheet {
            max-width: 820px;
            margin: 0 auto;
            padding: 32px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            max-width: 820px;
            margin: 0 auto 16px;
        }

        .toolbar a,
        .toolbar button {
            height: 34px;
            padding: 0 16px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 7px;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
        }

        .toolbar button {
            border-color: #1769e0;
            background: #1769e0;
            color: #fff;
        }

        .head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 14px;
            border-bottom: 2px solid #0d2b57;
        }

        .head h1 {
            margin: 0;
            font-size: 18px;
            color: #0d2b57;
        }

        .head p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #64748b;
        }

        .meta {
            text-align: right;
            font-size: 11px;
            color: #64748b;
            white-space: nowrap;
        }

        table {
            width: 100%;
            margin-top: 18px;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f1f5f9;
            color: #475569;
            font-size: 10.5px;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        td.no,
        th.no {
            width: 40px;
            text-align: center;
            color: #64748b;
        }

        td.total,
        th.total {
            width: 110px;
            text-align: center;
        }

        tfoot td {
            font-weight: 700;
            background: #f8fafc;
        }

        .empty {
            margin-top: 24px;
            padding: 24px;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }

        @media print {
            body { padding: 0; background: #fff; }
            .toolbar { display: none; }
            .sheet { max-width: none; padding: 0; border-radius: 0; box-shadow: none; }
            th { background: #f1f5f9 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>

<body>

    <div class="toolbar">
        <a href="{{ route('pembimbing.features.index') }}">&larr; Kembali ke daftar feature</a>
        <button type="button" onclick="window.print()">Cetak Sekarang</button>
    </div>

    <div class="sheet">

        <div class="head">
            <div>
                <h1>Daftar Master Feature</h1>
                <p>PT Mitra Inovasi Unggul &bull; Sistem Informasi PKL</p>
            </div>

            <div class="meta">
                Dicetak: {{ now()->format('d/m/Y H:i') }}<br>
                Total: {{ $features->count() }} feature
                @if ($cari !== '')
                    <br>Pencarian: "{{ $cari }}"
                @endif
            </div>
        </div>

        @if ($features->count() > 0)

            <table>
                <thead>
                    <tr>
                        <th class="no">No</th>
                        <th>Nama Feature</th>
                        <th class="total">Dipakai di Order</th>
                        <th>Dibuat</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($features as $index => $feature)
                        <tr>
                            <td class="no">{{ $index + 1 }}</td>
                            <td>{{ $feature->nama }}</td>
                            <td class="total">{{ $feature->orders_count }}</td>
                            <td>{{ $feature->created_at?->format('d/m/Y') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="2">Jumlah</td>
                        <td class="total">{{ $features->sum('orders_count') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>

        @else

            <div class="empty">
                Belum ada data feature untuk dicetak.
            </div>

        @endif

    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>

</body>

</html>
