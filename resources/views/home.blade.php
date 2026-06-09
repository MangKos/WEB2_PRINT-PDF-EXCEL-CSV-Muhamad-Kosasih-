<!DOCTYPE html>
<html>
<head>
    <title>Sistem Manajemen Mahasiswa</title>
    <style>
        body {
            margin: 20px;
            font-family: Arial, sans-serif;
        }
        a {
            display: inline-block;
            margin: 5px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 3px;
        }
        a:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<h2>Tambah Data Mahasiswa</h2>

<form action="/tambah" method="POST">
    @csrf
    
    <input type="text" name="nama" placeholder="Nama" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="role" placeholder="Role" required>
    
    <button type="submit">Tambah</button>
</form>

</body>
</html>