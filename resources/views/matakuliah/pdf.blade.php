<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Mata Kuliah</title>
    <style>
        body { font-family: sans-serif; }
        .header-table, .data-table { width: 100%; border-collapse: collapse; }
        .data-table th, .data-table td { border: 1px solid black; padding: 8px; text-align: left; }
        .data-table th { background-color: #f2f2f2; }
        .header-table td { border: 0; }
        .logo { width: 80px; }
        .header-text { text-align: center; }
        .report-title { text-align: center; margin-top: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>
    {{-- Kop Surat --}}
    <table class="header-table">
        <tr>
            <td style="width: 15%;">
                @php
                    $logoPath = public_path('images/polbeng-bg.png');
                    $logoData = base64_encode(file_get_contents($logoPath));
                    $logoSrc = 'data:image/png;base64,' . $logoData;
                @endphp
                <img src="{{ $logoSrc }}" class="logo" alt="Logo Polbeng">
            </td>
            <td class="header-text">
                <h2>POLITEKNIK NEGERI BENGKALIS</h2>
                <h3>JURUSAN TEKNIK INFORMATIKA</h3>
                <p>Jalan Bathin Alam, Sungai Alam, Bengkalis, Riau 28711</p>
            </td>
        </tr>
    </table>
    <hr>

    {{-- Judul Laporan --}}
    <h1 class="report-title">Laporan Data Mata Kuliah</h1>

    {{-- Tabel Data Mata Kuliah --}}
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Mata Kuliah</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($matakuliah as $mk)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mk->kode_mk }}</td>
                <td>{{ $mk->nama_mk }}</td>
                <td>{{ $mk->sks }}</td>
                <td>{{ $mk->semester }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
