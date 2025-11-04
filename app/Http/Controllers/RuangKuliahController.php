<?php

namespace App\Http\Controllers;

use App\Models\RuangKuliah;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RuangKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ruangKuliahs = RuangKuliah::latest()->get();
        return view('ruang_kuliah.index', compact('ruangKuliahs'));
    }

    /**
     * Show the form for creating a new resource. 
     */
    public function create()
    {
        return view('ruang_kuliah.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request -> validate([
            'kode_ruangan' => 'required|string|unique:ruang_kuliahs,kode_ruangan',
            'nama_ruangan' => 'required|string|max:255',
            'foto_ruangan' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' // validasi untuk gambar
        ]);

        $path = null;
        // 2. Handle File Upload
        if ($request->hasFile('foto_ruangan')) {
            // simpan gambar ke storage/app/public/foto_ruangan
            // Nama file akan di generate secara acak untuk menghindari duplikat
            $path = $request->file('foto_ruangan')->store('foto_ruangan', 'public');
        }

        // 3. Simpan Data ke Database
        RuangKuliah::create([
            'kode_ruangan' => $request->kode_ruangan,
            'nama_ruangan' => $request->nama_ruangan,
            'foto_ruangan' => $path // Simpan path file ke database
        ]);

        // 4. Redirect dengan pesan sukses
        return redirect()->route('ruang_kuliah.index')->with('success', 'Ruang Kuliah baru berhasil ditambahkan.');
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    { $ruang_kuliah = RuangKuliah::findOrFail($id);
        return view('ruang_kuliah.edit', compact('ruang_kuliah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RuangKuliah $ruang_kuliah)
    {
        // 1. Validasi input
        $request->validate([
            'kode_ruangan' => 'required|string|unique:ruang_kuliahs,kode_ruangan,' . $ruang_kuliah->id,
            'nama_ruangan' => 'required|string|max:255',
            'foto_ruangan' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // 2. Cek jika ada file foto baru
        $path = $ruang_kuliah->foto_ruangan; // path lama

        if ($request->hasFile('foto_ruangan')) {
            // hapus file lama jika ada
            if ($path && \Storage::disk('public')->exists($path)) {
                \Storage::disk('public')->delete($path);
            }

            // simpan file baru
            $path = $request->file('foto_ruangan')->store('foto_ruangan', 'public');
        }

        // 3. Update data ke database
        $ruang_kuliah->update([
            'kode_ruangan' => $request->kode_ruangan,
            'nama_ruangan' => $request->nama_ruangan,
            'foto_ruangan' => $path,
        ]);

        // 4. Redirect dengan pesan sukses
        return redirect()->route('ruang_kuliah.index')->with('success', 'Data ruang kuliah berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RuangKuliah $ruang_kuliah)
    {
        //Hapus data di database
        $ruang_kuliah->delete();

        return redirect()->route(('ruang_kuliah.index'));
    }


    /**
     * Cetak PDF
     */

    public function cetakPdf()
    {
         $ruangKuliahs = RuangKuliah::orderBy('kode_ruangan')->get();

    $pdf = PDF::loadView('ruang_kuliah.pdf', ['ruangKuliahs' => $ruangKuliahs]);
    return $pdf->stream('laporan-ruang-kuliah.pdf');
        // // 1️⃣ Ambil semua data ruang kuliah, urutkan sesuai kebutuhan
        // $ruang_kuliah = RuangKuliah::orderBy('nama_ruangan')->get();

        // // 2️⃣ Load view dan kirim datanya ke blade
        // $pdf = Pdf::loadView('ruang_kuliah.pdf', compact('ruang_kuliah'));

        // // 3️⃣ Tampilkan PDF langsung di browser
        // return $pdf->stream('laporan-ruang-kuliah.pdf');
    }
}
