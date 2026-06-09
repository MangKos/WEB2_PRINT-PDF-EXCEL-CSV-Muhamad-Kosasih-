<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // Display list of mahasiswa
    public function index()
    {
        $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    // Show create form
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Store new mahasiswa
    public function store(Request $request)
    {
        Mahasiswa::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role
        ]);

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan');
    }

    // Edit mahasiswa
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // Update mahasiswa
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->update([
            'nama' => $request->nama,
            'email' => $request->email,
            'role' => $request->role
        ]);

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui');
    }

    // Delete mahasiswa
    public function destroy($id)
    {
        Mahasiswa::findOrFail($id)->delete();
        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus');
    }

    // Export to CSV
    public function exportCsv()
    {
        $fileName = 'mahasiswa.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'ID',
                'Nama',
                'Email',
                'Role'
            ], ',');

            $mahasiswas = Mahasiswa::all();

            foreach ($mahasiswas as $item) {
                fputcsv($file, [
                    $item->id,
                    $item->nama,
                    $item->email,
                    $item->role,
                ], ',');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Print to PDF
    public function print()
    {
        $mahasiswa = Mahasiswa::all();
        return view('mahasiswa.print', compact('mahasiswa'));
    }

    // Export to Excel
    public function exportExcel()
    {
        $mahasiswa = Mahasiswa::all();

        return response()
            ->view('mahasiswa.excel', compact('mahasiswa'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename=mahasiswa.xls');
    }
}
