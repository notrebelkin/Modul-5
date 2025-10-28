<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu</title>
</head>
<body>
    <h2>Daftar Tamu</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Nomor Kamar</th>
            <th>Tanggal Check-In</th>
            <th>Tanggal Check-Out</th>
            <th>Status Pembayaran</th>
        </tr>

        @foreach ($tamu as $tm)
            <tr>
                <td>{{ $tm->id }}</td>
                <td>{{ $tm->nama }}</td>
                <td>{{ $tm->no_kamar }}</td>
                <td>{{ $tm->tanggal_checkin }}</td>
                <td>{{ $tm->tanggal_checkout }}</td>
                <td>{{ $tm->status_pembayaran }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>