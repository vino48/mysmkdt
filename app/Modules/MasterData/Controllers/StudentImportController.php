<?php

namespace App\Modules\MasterData\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class StudentImportController extends Controller
{
    public function showForm()
    {
        return view('master.students.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $import = new StudentsImport;
        Excel::import($import, $request->file('file'));

        return redirect()->route('students.index')
            ->with('success', "Import berhasil: {$import->getImported()} siswa ditambahkan, {$import->getSkipped()} dilewati.");
    }
}

