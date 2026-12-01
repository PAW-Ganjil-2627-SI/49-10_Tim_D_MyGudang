<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\SupplierController;
// use App\Http\Controllers\RakController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});

Route::middleware('auth')->group(function () {

    // Dashboard utama
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // MODUL KATALOG BARANG

    // Semua pengguna dapat melihat barang
    Route::get('/barang', [BarangController::class, 'index'])
        ->name('barang.index');

    Route::get('/barang/{barang}', [BarangController::class, 'show'])
        ->name('barang.show');


    // Hanya admin yang dapat mengelola barang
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


    // LOGOUT

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});



// CEK KONEKSI DATABASE

Route::get('/cek-koneksi', function () {

    try {

        DB::connection()->getPdo();

        $database = DB::connection()->getDatabaseName();

        $tabelAda = Schema::hasTable('barang');

        $jumlahBarang = $tabelAda
            ? DB::table('barang')->count()
            : 0;

        return response()->json([

            'status' => 'Koneksi berhasil',

            'database' => $database,

            'tabel_barang' => $tabelAda
                ? 'ada'
                : 'belum ada (jalankan php artisan migrate)',

            'jumlah_barang' => $jumlahBarang,

        ]);

    } catch (\Exception $e) {

        return response()->json([

            'status' => 'Koneksi gagal',

            'pesan' => $e->getMessage(),

        ], 500);

    }

});

Route::middleware('auth')->group(function () {
    Route::resource('raks', RakController::class)->only(['index', 'create', 'store']);

    // hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('raks', RakController::class)->only(['edit', 'update', 'destroy']);

        // Route::resource('suppliers', SupplierController::class);
    });
});

// Route::resource('suppliers', SupplierController::class);

Route::middleware(['auth'])->group(function () {
    Route::resource('suppliers', SupplierController::class);
});
    