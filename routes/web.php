<?php

// use App\Models\Barang;

use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\AuthController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return redirect()->route('barang.index');
});

// Route::resource('barang', BarangController::class);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {

    //pelihat
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');


        //pengedit
        Route::middleware('admin')->group(function () {
            Route::get('/barang/create', [BarangController::class, 'create'])
            ->name('barang.create');

            Route::post('/barang', [BarangController::class, 'store'])
            ->name('barang.store');

            Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])
            ->name('barang.edit');

            Route::put('/barang/{barang}', [BarangController::class, 'update'])
            ->name('barang.update');

            Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])
            ->name('barang.destroy');

            });

    Route::get('/barang/{barang}', [BarangController::class, 'show'])
        ->name('barang.show');

});


Route::get('/cek-koneksi', function () {
    try {
        DB::connection()->getPdo();

        $database    = DB::connection()->getDatabaseName();
        $tabelAda    = Schema::hasTable('barang');
        $jumlahBarang = $tabelAda ? DB::table('barang')->count() : 0;

        return response()->json([
            'status'        => 'Koneksi berhasil',
            'database'      => $database,
            'tabel_barang'  => $tabelAda ? 'ada' : 'belum ada (jalankan php artisan migrate)',
            'jumlah_barang' => $jumlahBarang,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'Koneksi gagal',
            'pesan'  => $e->getMessage(),
        ], 500);
    }
});

