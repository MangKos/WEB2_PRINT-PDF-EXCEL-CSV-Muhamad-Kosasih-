<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Print - Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h2 { margin-bottom: 6px; }
        .meta { color: #666; font-size: 13px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background:#f0f0f0; }
    </style>
</head>
<body onload="window.print()">

<h2>Data Mahasiswa</h2>
<div class="meta">Tanggal: {{ date('d-m-Y H:i:s') }}</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mahasiswa as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->role }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>