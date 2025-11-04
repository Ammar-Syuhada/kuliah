<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>


    <div class="container mt-5">
        <h2>Edit Data Mata Kuliah</h2>
        <hr>
        <form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode MK</label>
                <input type="text" name="kode_mk" class="form-control"
                    value="{{ old('kode_mk', $matakuliah->kode_mk) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama MK</label>
                <input type="text" name="nama_mk" class="form-control"
                    value="{{ old('nama_mk', $matakuliah->nama_mk) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">SKS</label>
                <input type="number" name="sks" class="form-control" value="{{ old('sks', $matakuliah->sks) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Semester</label>
                <input type="number" name="semester" class="form-control"
                    value="{{ old('semester', $matakuliah->semester) }}" required>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">Batal</a>
