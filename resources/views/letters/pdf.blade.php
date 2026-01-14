<!-- resources/views/letters/pdf.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Surat Masuk</title>
</head>
<body>
    <h1>Laporan Surat Masuk</h1>
    <table border="1" width="100%">
        <thead>
            <tr>
                <th>No Surat</th>
                <th>Judul Surat</th>
                <th>Tanggal Surat</th>
                <th>Pengirim</th>
                <th>Maksud Surat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($letters as $letter)
                <tr>
                    <td>{{ $letter->no_surat }}</td>
                    <td>{{ $letter->judul_surat }}</td>
                    <td>{{ $letter->tanggal_surat }}</td>
                    <td>{{ $letter->pengirim }}</td>
                    <td>{{ $letter->maksud_surat }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
