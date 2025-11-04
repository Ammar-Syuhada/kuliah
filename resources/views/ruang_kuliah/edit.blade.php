<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ruang Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Ruang Kuliah</h2>

    <form action="{{ route('ruang_kuliah.update', $ruang_kuliah->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="kode_ruangan" class="form-label">Kode Ruangan</label>
            <input type="text" name="kode_ruangan" id="kode_ruangan" class="form-control" 
                   value="{{ old('kode_ruangan', $ruang_kuliah->kode_ruangan) }}" required>
            @error('kode_ruangan') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="mb-3">
            <label for="nama_ruangan" class="form-label">Nama Ruangan</label>
            <input type="text" name="nama_ruangan" id="nama_ruangan" class="form-control" 
                   value="{{ old('nama_ruangan', $ruang_kuliah->nama_ruangan) }}" required>
            @error('nama_ruangan') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="mb-3">
            <label for="foto_ruangan" class="form-label">Foto Ruangan</label>
            <input type="file" name="foto_ruangan" id="foto_ruangan" class="form-control">
            @if ($ruang_kuliah->foto_ruangan)
                <div class="mt-2">
                    <p>Foto Saat Ini:</p>
                    <img src="{{ Storage::url($ruang_kuliah->foto_ruangan) }}" alt="Foto Ruangan" width="200" class="img-thumbnail">
                </div>
            @endif
            @error('foto_ruangan') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="{{ route('ruang_kuliah.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
</body>
</html>
