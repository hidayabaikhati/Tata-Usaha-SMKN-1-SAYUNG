<?php

namespace App\Imports;

use App\Models\Guru;
use Maatwebsite\Excel\Concerns\ToModel;

class GuruImport implements ToModel
{

    public function model(array $row)
    {

        // skip header
        if ($row[0] == 'nama') {
            return null;
        }

        $nama  = $row[0] ?? null;
        $nip   = $row[1] ?? null;
        $nuptk = $row[2] ?? null;
        $email = $row[3] ?? null;
        $hp    = $row[4] ?? null;


        // cek duplikat
        $duplicate = Guru::where('nip',$nip)
            ->orWhere('nuptk',$nuptk)
            ->exists();


        return new Guru([
            'nama' => $nama,
            'nip' => $nip,
            'nuptk' => $nuptk,
            'email' => $email,
            'hp' => $hp,
            'is_duplicate' => $duplicate
        ]);

    }

}