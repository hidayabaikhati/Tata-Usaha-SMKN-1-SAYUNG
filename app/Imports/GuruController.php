<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use App\Imports\GuruImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class GuruController extends Controller
{

    public function index()
    {
        // pagination agar lebih ringan
        $gurus = Guru::latest()->paginate(10);

        return view('guru.index', compact('gurus'));
    }


    public function show($id)
    {
        $item = Guru::findOrFail($id);

        return view('guru.show', compact('item'));
    }


    public function edit($id)
    {
        $guru = Guru::findOrFail($id);

        return view('guru.edit', compact('guru'));
    }


    /**
     * IMPORT CSV / EXCEL
     */

 public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt,xls,xlsx'
    ]);

    try {

        $import = new GuruImport();

        Excel::import($import, $request->file('file'));

        // ambil id baru
        $newIds = $import->getNewIds();

        return redirect()->route('guru.index')
            ->with('success','Berhasil mengimpor '.count($newIds).' data.')
            ->with('new_ids',$newIds);

    } catch (\Exception $e) {

        return back()->with('error',$e->getMessage());
    }
}
}