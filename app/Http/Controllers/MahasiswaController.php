<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel; // <---- Import Excel
use App\Imports\MahasiswasImport;   // <---- Import class Importer Kita

class MahasiswaController extends Controller
{
    /**
     * Menampilkaan Daftar semua mahasiswa
     */
    public function index() {
        $mahasiswas = Mahasiswa::orderBy('created_at', 'DESC')->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Menampilkan form untuk membuat mahasiswa baru
     */
    public function create() {
        return view('mahasiswa.create');
    }
    /**
     * Menyimpan data mahasiswa baru ke database
     */
    public function store(Request $request, Mahasiswa $mahasiswa) {
        // validasi input
        $request->validate([
            'nama'=> 'required|string|max:255',
            'nim'=> 'required|string|unique:mahasiswas,nim|max:10',
            'jenis_kelamin'=> 'required|in:Laki-laki,Perempuan',
            'prodi' => 'required|string|max:255',
            'tahun_angkatan' => 'required|digits:4',
            'tanggal_lahir' => 'required|date',
        ]);    

        //simpan ke database
        Mahasiswa::create($request->all());

        // redirect ke halaman index dengan pesan sukses
        return redirect()->route('mahasiswa.index')->with('success','Data mahasiswa berhasil ditambahkan.');
    }

    //Fungsi update
    public function update(Request $request, Mahasiswa $mahasiswa) {
        //Validasi input
        $request->validate([
            'nama'=> 'required|string|max:255',
            'nim'=> 'required|string|unique:mahasiswas,nim,' . $mahasiswa->id,
            'jenis_kelamin'=> 'required|in:Laki-laki,Perempuan',
            'prodi' => 'required|string|max:255',
            'tahun_angkatan' => 'required|digits:4',
            'tanggal_lahir' => 'required|date',
        ]);

        //update data ke database
        $mahasiswa->update($request->all());

        return redirect()->route(('mahasiswa.index'))->with('success', 'Data mahasiswa berhasil diperbaharui');
    }
    
    //Fungsi Edit
    public function edit(Mahasiswa $mahasiswa)
    {
            return view('mahasiswa.edit', compact('mahasiswa'));
    }
    
    public function destroy(Mahasiswa $mahasiswa)
        {
            // Hapus data di database
            $mahasiswa->delete();

            return redirect()->route(('mahasiswa.index'))->with('success', 'Data mahasiswa berhasil di hapus');
        }

        /**
         * tampilkan form input file
         */

        public function showImportForm() {
            return view('mahasiswa.import');
        }
        /**
         * Mengimport data mahasiswa dari file excel
         */
        public function import(Request $request) {
            //validasi file yanng diupload
            $request->validate([
                'file' => 'required|mimes:xlsx,xls'
            ]);

            //Proses import
            Excel::import(new MahasiswasImport(), $request->file('file'));

            //redirect kembali dengan pesan sukses
            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diimpor dari Excel');
        }

        public function cetakPdf() {
            // 1. Ambil semua data mahasiswa urutkan berdasarkan prodi dan nim
            $mahasiswas = Mahasiswa::orderBy('prodi')->orderBy('nim')->get();

            // 2. Load view 'mahasiswa.pdf' dan teruskan datanya
            $pdf = PDF::loadView('mahasiswa.pdf', ['mahasiswas' => $mahasiswas]);

            // 3. Perintah mengubah HTMl tersebut menjadi PDF dan Unduh file PDF
            return $pdf->stream('laporan-data-mahasiswa.pdf');
        }
}
