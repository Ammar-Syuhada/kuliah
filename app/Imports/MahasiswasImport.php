<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class MahasiswasImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        \Log::info('Import Row:', $row);
        // ✅ Skip baris kosong agar tidak error
        if (
            !isset($row['nama']) || $row['nama'] === null || trim($row['nama']) === ''
        ) {
            return null;
        }

        return new Mahasiswa([
            'nama'           => $row['nama'],
            'nim'            => $row['nim'] ?? null,
            'jenis_kelamin'  => $row['jenis_kelamin'] ?? null,
            'prodi'          => $row['prodi'] ?? null,
            'tahun_angkatan' => $row['tahun_angkatan'] ?? null,
            'tanggal_lahir'  => $this->parseDate($row['tanggal_lahir'] ?? null),
        ]);
    }

    private function parseDate($value)
    {
        try {
            if (is_numeric($value)) {
                return Carbon::instance(Date::excelToDateTimeObject($value))->format('Y-m-d');
            } else {
                return Carbon::parse($value)->format('Y-m-d');
            }
        } catch (\Exception $e) {
            return null;
        }
    }
}
