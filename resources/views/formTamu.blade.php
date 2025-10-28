<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
</head>
<body>
    <h2>Input Data Tamu</h2>

    <form action="/simpanTamu" method="POST">
        @csrf
        <label>Nama:</label><br>
        <input type="text" name="nama"><br><br>
        
        <label>No Kamar:</label><br>
        <input type="text" name="no_kamar"><br><br>
        
        <label>Tanggal Check-In:</label><br>
        <input type="date" name="tanggal_checkin"><br><br>

        <label>Tanggal Check-Out:</label><br>
        <input type="date" name="tanggal_checkout"><br><br>

        <label for="status_pembayaran">Status Pembayaran:</label><br>
        <select name="status_pembayaran" id="status_pembayaran">
            <option value="Lunas">Lunas</option>
            <option value="Belum Lunas">Belum Lunas</option>
        </select><br><br>
        
        <button type="submit">Simpan</button>
</body>
</html>