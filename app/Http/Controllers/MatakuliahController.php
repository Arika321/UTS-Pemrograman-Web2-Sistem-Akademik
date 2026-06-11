<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use App\Exports\MatakuliahExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class MatakuliahController extends Controller
{
    public function index()
    {
        $matakuliah = Matakuliah::with('jurusan')->get();
        return view('matakuliah.index', compact('matakuliah'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();
        return view('matakuliah.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        Matakuliah::create($request->all());
        return redirect('/matakuliah')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $matakuliah = Matakuliah::findOrFail($id);
        $jurusan = Jurusan::all();

        return view('matakuliah.edit', compact('matakuliah', 'jurusan'));
    }

    public function update(Request $request, $id)
    {
        $matakuliah = Matakuliah::findOrFail($id);
        $matakuliah->update($request->all());

        return redirect('/matakuliah')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Matakuliah::destroy($id);
        return redirect('/matakuliah')->with('success', 'Data berhasil dihapus');
    }
    public function exportExcel()
{
    return Excel::download(
        new MatakuliahExport(),
        'data_matakuliah.xlsx'
    );
}

public function exportPdf()
{
    $matakuliah = Matakuliah::with('jurusan')->get();

    $pdf = Pdf::loadView(
        'matakuliah.pdf',
        compact('matakuliah')
    );

    return $pdf->download('data_matakuliah.pdf');
}
}