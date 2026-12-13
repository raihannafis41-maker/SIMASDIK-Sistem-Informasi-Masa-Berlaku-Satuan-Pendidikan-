<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Laporan SIMASDIK - Petugas</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 20px;
        }

        h2,
        p {
            text-align: center;
            margin: 5px 0;
        }

        h2 {
            color: #198754;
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

        .aksi {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .tombol {
            display: inline-block;
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
        }

        .tombol-cetak {
            background: #198754;
        }

        .tombol-cetak:hover {
            background: #146c43;
        }

        .tombol-kembali {
            background: #6c757d;
        }

        .tombol-kembali:hover {
            background: #565e64;
        }

        @media print {
            .aksi {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>

    <div class="aksi">
        <a href="{{ route('petugas.laporan.index', request()->query()) }}"
            class="tombol tombol-kembali">
            Kembali ke Laporan
        </a>

        <button class="tombol tombol-cetak" onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    <h2>LAPORAN SIMASDIK</h2>

    <p>Sistem Informasi Masa Berlaku Satuan Pendidikan</p>

    <p>
        Laporan Petugas
    </p>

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
                <td>
                    {{ is_scalar($nilai) || $nilai === null ? ($nilai ?? '-') : '-' }}
                </td>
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