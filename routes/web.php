<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Mahasiswa;

Route::get('/', function () {
    $mahasiswa = Mahasiswa::all();
    return view('home', compact('mahasiswa'));
});

Route::post('/tambah', function (Request $request) {

    Mahasiswa::create([
        'nama'  => $request->nama,
        'email' => $request->email,
        'role'  => $request->role
    ]);

    return redirect('/');
});

Route::get('/contoh/{nama}', function ($nama) {
    return view('contoh', compact('nama'));
});

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/', [MahasiswaController::class, 'index'])->name('index');
    Route::get('/create', [MahasiswaController::class, 'create'])->name('create');
    Route::post('/', [MahasiswaController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [MahasiswaController::class, 'edit'])->name('edit');
    Route::put('/{id}', [MahasiswaController::class, 'update'])->name('update');
    Route::delete('/{id}', [MahasiswaController::class, 'destroy'])->name('destroy');

    Route::get('/export-csv', [MahasiswaController::class, 'exportCsv'])
        ->name('export-csv');
    Route::get('/print', [MahasiswaController::class, 'print'])
        ->name('print');
    Route::get('/export-excel', [MahasiswaController::class, 'exportExcel'])
        ->name('export-excel');
});
