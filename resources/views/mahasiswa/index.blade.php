<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
</head>
<body>

    <h2>Data Mahasiswa</h2>

    <table border="1" width="100%" cellspacing="0" cellpadding="5">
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

    <br>

    <a href="{{ route('mahasiswa.print') }}" target="_blank">
        Export PDF
    </a>

    <br><br>

    <a href="{{ route('mahasiswa.export-csv') }}" target="_blank">
        Export CSV
    </a>

    <br><br>

    <a href="{{ route('mahasiswa.export-excel') }}" target="_blank">
        Export Excel
    </a>

</body>
</html>