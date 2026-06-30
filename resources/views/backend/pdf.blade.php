<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Workshop IT</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #777; padding: 8px; text-align: left; }
        th { background-color: #343a40; color: #fff; } /* Sudah diperbaiki menjadi background-color */
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA WORKSHOP IT</h2>
        <p>Dicetak pada tanggal: {{ date('d-m-Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">ID</th>
                <th>Tema Workshop</th>
                <th>Pembicara</th>
                <th>Lokasi</th>
                <th>Tanggal</th>
                <th>Penyelenggara</th>
            </tr>
        </thead>
        <tbody>
            @foreach($workshops as $w)
            <tr>
                <td class="text-center">{{ $w->id_workshop }}</td>
                <td><strong>{{ $w->tema }}</strong></td>
                <td>{{ $w->pembicara }}</td>
                <td>{{ $w->lokasi }}</td>
                <td>{{ \Carbon\Carbon::parse($w->tanggal)->format('d-m-Y') }}</td>
                <td>{{ $w->penyelenggara }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>