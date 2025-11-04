<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::orderBy('created_at', 'DESC')->get();
        return view('dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        //validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'nidn' => 'required|string|unique:dosens,nidn|max:20',
            'jabatan' => 'required|string|max:100',
            'email' => 'required|email|unique:dosens,email',
            'telepon' => 'required|string|max:20',
        ]);

        Dosen::create($request->all());

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    //Fungsi Update
    public function update(Request $request, Dosen $dosen) {
        //validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'nidn' => 'required|string|unique:dosens,nidn,' . $dosen->id,
            'jabatan' => 'required|string|max:100',
            'email' => 'required|email|unique:dosens,email,' . $dosen->id,
            'telepon' => 'required|string|max:20',
        ]);

        //update data ke database
        $dosen->update($request->all());

        return redirect()->route(('dosen.index'))
         ->with('success', 'Data dosen berhasil diperbaharui.');


    }

    // Fungsi edit
    public function edit (Dosen $dosen) {
        return view('dosen.edit',compact('dosen'));
    }

    //fungsi Hapus
    public function destroy(Dosen $dosen) {
        //Hapus data di database
        $dosen->delete();

        return redirect()->route(('dosen.index'))
         ->with('success', 'Data dosen berhasil dihapus.');
    }

    public function cetakPdf()
    {
        $dosen = Dosen::all();
        $pdf = Pdf::loadView('dosen.pdf', compact('dosen'));
        return $pdf->download('data_dosen.pdf');
    }
}
