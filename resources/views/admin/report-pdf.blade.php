<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>
        Laporan Kebersihan
    </title>

    <style>

        body {
            font-family: Arial, sans-serif;
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

    </style>
</head>
<body>

    <h1>
        Laporan Sistem Kebersihan
    </h1>

    <p>
        Tanggal Cetak:
        {{ now()->format('d M Y H:i') }}
    </p>

    <table>

        <tr>
            <th>Total User</th>
            <td>{{ $totalUsers }}</td>
        </tr>

        <tr>
            <th>Total Laporan</th>
            <td>{{ $totalReports }}</td>
        </tr>

        <tr>
            <th>Total Aksi Bersih</th>
            <td>{{ $totalCleanups }}</td>
        </tr>

        <tr>
            <th>Reward Ditukar</th>
            <td>{{ $totalRewards }}</td>
        </tr>

    </table>

</body>
</html>
