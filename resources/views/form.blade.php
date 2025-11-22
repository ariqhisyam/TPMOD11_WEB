<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
</head>
<body style="font-family: Arial; margin: 40px;">
    <h2>Input Data Mahasiswa</h2>

    <form action="/simpan" method="POST">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="nama" required><br><br>

        <label>NIM:</label><br>
        <input type="text" name="nim" required><br><br>

        <button type="submit">Simpan ke Session</button>
    </form>
</body>
</html>
