<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan SIMASDIK</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #222;
        }

        h2,
        p {
            text-align: center;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .ringkasan {
            margin-top: 20px;
        }

        @media print {
            .tombol-cetak {
                display: none;
            }
        }
    </style>
</head>

<body>

    <button class="tombol-cetak" onclick="window.print()">
        Cetak Laporan
    </button>

    <h2>LAPORAN SIMASDIK</h2>
    <p>Sistem Informasi Masa Berlaku Satuan Pendidikan</p>

    <p>
        Jenis Laporan:
        {{ ucfirst($jenis ?? '-') }}
    </p>

    <p>
        Periode:
        {{ request()->query('tanggalmulai') ?: 'Semua tanggal' }}
        -
        {{ request()->query('tanggalakhir') ?: 'Sekarang' }}
    </p>

    <div class="ringkasan">
        <strong>Ringkasan Laporan</strong>

        @foreach (($ringkasan ?? []) as $nama => $nilai)
        <p style="text-align:left">
            {{ ucfirst($nama) }}: {{ $nilai }}
        </p>
        @endforeach
    </div>

    <table>
        <thead>
            <tr>
                @foreach (($kolom ?? []) as $judul)
                <th>{{ $judul }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse (($dataLaporan ?? []) as $baris)
            <tr>
                @foreach ($baris as $nilai)
                <td>{{ is_scalar($nilai) || $nilai === null ? ($nilai ?? '-') : '-' }}</td>
                @endforeach
            </tr>
            @empty
            <tr>
                <td colspan="{{ max(count($kolom ?? []), 1) }}">
                    Tidak ada data laporan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>

</html>