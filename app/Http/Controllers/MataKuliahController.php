<?php

namespace App\Http\Controllers;

use App\Imports\MataKuliahImport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MataKuliah;
use Exception;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    /**
     * Menampilkan daftar semua mata kuliah
     */
    public function index()
    {
        $mata_kuliahs = MataKuliah::orderBy('created_at', 'DESC')->get();
        return view('matakuliah.index', compact('mata_kuliahs'));
    }

    /**
     * Menampilkan form untuk menambah mata kuliah baru
     */
    public function create()
    {
        return view('matakuliah.create');
    }

    /**
     * Menyimpan data mata kuliah baru ke database
     */
    public function store(Request $request)
    {
        // validasi input
        $request->validate([
            'kode_mk' => 'required|string|unique:mata_kuliahs,kode_mk|max:10',
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1',
            'semester' => 'required|integer|min:1',
        ]);

        // simpan ke database
        MataKuliah::create($request->all());

        // redirect ke halaman index dengan pesan sukses
        return redirect()->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    // Fungsi Update
    public function update(Request $request, MataKuliah $matakuliah) {
        // validasi input
        $request->validate([
            'kode_mk' => 'required|string|unique:mata_kuliahs,kode_mk,' . $matakuliah->id,
            'nama_mk' => 'required|string|max:255',
            'sks' => 'required|integer|min:1',
            'semester' => 'required|integer|min:1',
        ]);

        //update data ke database
        $matakuliah->update($request->all());

        return redirect()->route(('matakuliah.index'))->with('success', 'Data Matakuliah berhasil diperbaharui');
    }

    //Fungsi Edit
    public function edit (MataKuliah $matakuliah) {
        return view('matakuliah.edit', compact('matakuliah'));
    }
    // Fungsi Hapus
    public function destroy(MataKuliah $matakuliah) {
        //Hapus data di database
        $matakuliah->delete();

        return redirect()->route(('matakuliah.index'))->with('success', 'Data MataKuliah berhasil dihapus');
    }

    /**
     * TAmpilkan form input file
     */

    public function showImportForm() {
        return view('matakuliah.import');
    }

    /**
     * Mengimpor data mata kuliah dari file Excel
     */
    public function import (Request $request) {
        // Validasi file yang diupload
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        // Proses import
        Excel::import(new MataKuliahImport(), $request->file('file'));

        // Redirect kembali dengan pesan sukses
        return redirect()->route('matakuliah.index')->with('success', 'Data Mata Kuliah berhasil diimport dari Excel');
    }

    public function cetakPdf () {
        $matakuliah = MataKuliah::all();
        $pdf = Pdf::loadView('matakuliah.pdf', compact('matakuliah'));
        return $pdf->download('data_matakuliah.pdf');
        
    }
}