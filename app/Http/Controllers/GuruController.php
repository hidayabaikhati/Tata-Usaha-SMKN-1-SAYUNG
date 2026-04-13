<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuruController extends Controller
{
    public function index()
    {
        $title = "Daftar Guru / Tendik";
        
        // Mengurutkan agar data duplikat baru muncul di paling atas
        $tendiks = Guru::orderBy('is_new_duplicate', 'desc')
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);

        return view('guru.index', compact('tendiks', 'title'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file');
        $fileData = file($file->getRealPath());
        $data = array_slice($fileData, 1);

        DB::beginTransaction();
        try {
            foreach ($data as $line) {
                $row = str_getcsv($line);
                
                $nama = $row[0];
                $nip  = $row[1] ?? null;
                $nik  = $row[2] ?? null;

                // Cek apakah NIP atau NIK sudah ada di database
                $exists = Guru::where(function($query) use ($nip, $nik) {
                    if ($nip) $query->where('nip', $nip);
                    if ($nik) $query->orWhere('nik', $nik);
                })->exists();

                Guru::create([
                    'nama' => $nama,
                    'nip'  => $nip,
                    'nik'  => $nik,
                    'jk'   => $row[3] ?? null,
                    'status_kepegawaian' => $row[4] ?? null,
                    'is_duplicate' => $exists ? true : false,
                    'is_new_duplicate' => $exists ? true : false, // Penanda Permanen
                ]);
            }
            DB::commit();
            return redirect()->back()->with('success', 'Data berhasil diimport!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal import data.');
        }
    }

    public function show($id)
    {
        $guru = Guru::findOrFail($id);

        // Opsional: Tanda duplikat hilang HANYA jika admin sudah melihat detailnya
        // Jika ingin tetap ada selamanya, hapus baris update di bawah ini
        if ($guru->is_new_duplicate) {
            $guru->update(['is_new_duplicate' => false]);
        }

        return view('guru.show', compact('guru'));
    }
}