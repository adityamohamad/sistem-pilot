<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penerbangan - {{ $laporan->pilot->nama }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            line-height: 1.6;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        td {
            padding: 8px;
        }

        .info {
            background-color: #f2f2f2;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <h2>Laporan Penerbangan</h2>
    <hr>
    <p><strong>Nama Pilot:</strong> {{ $laporan->pilot->nama }}</p>
    <p><strong>Tanggal Penerbangan:</strong> {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d M Y') }}</p>
    <p><strong>Kode Penerbangan:</strong> {{ $laporan->jadwal->kode_penerbangan ?? '-' }}</p>
    <p><strong>Tujuan:</strong> {{ $laporan->jadwal->tujuan ?? '-' }}</p>

    <div class="info">
        <p>
            Dengan ini dilaporkan bahwa penerbangan dengan kode <strong>{{ $laporan->jadwal->kode_penerbangan ?? '-' }}</strong>
            menuju <strong>{{ $laporan->jadwal->tujuan ?? '-' }}</strong> telah dilaksanakan dengan baik oleh pilot
            <strong>{{ $laporan->pilot->nama }}</strong> pada tanggal
            <strong>{{ \Carbon\Carbon::parse($laporan->tanggal)->format('d F Y') }}</strong>.
        </p>
    </div>

    <h4>Isi Laporan:</h4>
    <p>{{ $laporan->isi_laporan }}</p>

    <p style="margin-top: 40px;">Ditetapkan oleh,<br><br><strong>Admin Sistem Penerbangan</strong></p>
</body>

</html>