<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;
use App\Exports\JurusanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::all();
        return view('jurusan.index', compact('jurusan'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        Jurusan::create($request->all());
        return redirect('/jurusan')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->update($request->all());

        return redirect('/jurusan')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Jurusan::destroy($id);
        return redirect('/jurusan')->with('success', 'Data berhasil dihapus');
    }

    public function exportExcel()
{
    return Excel::download(
        new JurusanExport(),
        'data_jurusan.xlsx'
    );
}

public function exportPdf()
{
    $jurusan = Jurusan::all();

    $pdf = Pdf::loadView(
        'jurusan.pdf',
        compact('jurusan')
    );

    return $pdf->download('data_jurusan.pdf');
}
}