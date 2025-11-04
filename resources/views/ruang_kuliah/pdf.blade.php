<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Ruang Kuliah</title>
    <style>
        body { 
            font-family: sans-serif; 
            font-size: 10pt; 
        } 
        .header-table, .data-table { 
            width: 100%;
            border-collapse: collapse; 
            margin-bottom: 20px;
        } 
        
        /* Styling untuk tabel data */
        .data-table, .data-table th, .data-table td {
            border: 1px solid black; 
        } 
        .data-table th, .data-table td { 
            padding: 8px; 
            text-align: left; 
            vertical-align: top; /* Penting untuk merapikan baris yang ada gambar */
        } 
        .data-table th { 
            background-color: #f2f2f2; 
        } 
        
        /* Styling untuk header */
        .header-table td {
            border: 0; 
            padding: 0 10px;
        } 
        .logo { 
            width: 80px; 
        } 
        .header-text { 
            text-align: center;
        }
        .header-text h2, .header-text h3, .header-text p {
            margin: 0; /* Hapus margin default pada header */
            line-height: 1.2;
        }
        .report-title { 
            text-align: center; 
            margin: 20px 0;
            font-size: 16pt;
        }
        
        /* Styling foto */
        .foto-preview { 
            max-width: 50px; 
            height: auto; 
            display: block; 
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td style="width: 15%;">
                @php
                    $logoPath = public_path('images/polbeng.png');
                    $logoData = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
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
    <h1 class="report-title">Laporan Data Ruang Kuliah</h1>
    <table class="data-table"> 
        <thead>
            <tr>
                <th style="width: 5%;">No</th> 
                <th style="width: 20%;">Kode Ruangan</th>
                <th style="width: 50%;">Nama Ruangan</th>
                <th style="width: 25%;">Foto Ruangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ruangKuliahs as $ruang)
                <tr>
                    <td>{{ $loop->iteration }}</td> 
                    <td>{{ $ruang->kode_ruangan }}</td>
                    <td>{{ $ruang->nama_ruangan }}</td>
                    <td>
                        @if ($ruang->foto_ruangan)
                            @php
                                $fotoPath = storage_path('app/public/' . $ruang->foto_ruangan);
                                $fotoData = file_exists($fotoPath) ? base64_encode(file_get_contents($fotoPath)) : '';
                                $fotoSrc = 'data:image/jpeg;base64,' . $fotoData;
                            @endphp
                            <img src="{{ $fotoSrc }}" class="foto-preview" alt="Foto Ruangan">
                        @else
                            Tidak Ada
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>