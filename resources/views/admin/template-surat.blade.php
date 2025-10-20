<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $surat->jenis_surat }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 50px; }
        .ttd { text-align: right; margin-top: 80px; }
        .ttd img { height: 80px; }
    </style>
</head>
<body>
    <h3 style="text-align:center; text-decoration:underline;">{{ strtoupper($surat->jenis_surat) }}</h3>
    <p style="text-align:center;">Nomor: {{ $surat->id }}/SK/{{ date('Y') }}</p>
    <br>

    <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>
    <table>
        <tr><td>Nama</td><td>:</td><td>{{ $surat->nama }}</td></tr>
        <tr><td>NIK</td><td>:</td><td>{{ $surat->nik }}</td></tr>
        <tr><td>Alamat</td><td>:</td><td>{{ $surat->alamat }}</td></tr>
    </table>

    <p>Adalah benar yang bersangkutan berdomisili di alamat tersebut.</p>

    <div class="ttd">
        <p>Sumbertlaseh, {{ date('d F Y') }}</p>
        <p>Kepala Desa</p>
        @if($surat->tanda_tangan)
            <img src="{{ asset('storage/' . $surat->tanda_tangan) }}" alt="Tanda Tangan Digital"><br>
        @endif
        <p><b>{{ $surat->nama_kades ?? 'Nama Kepala Desa' }}</b></p>
    </div>
</body>
</html>
