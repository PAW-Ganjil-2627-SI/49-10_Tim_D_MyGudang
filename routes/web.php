<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\ArmadaController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // admin
    Route::middleware('admin')->group(function () {

        // Katalog Barang: tambah, simpan, edit, update, hapus
        Route::resource('barang', BarangController::class)
            ->except(['index', 'show']);

        // Data Vendor / Supplier: tambah, simpan, edit, update, hapus
        Route::resource('suppliers', SupplierController::class)
            ->except(['index', 'show']);

        // Data Zonasi & Rak: tambah, simpan, edit, update, hapus
        Route::resource('raks', RakController::class)->except(['index', 'show']);

        // Data Armada Operasional: tambah, simpan, edit, update, hapus
        Route::resource('armada', ArmadaController::class)->except(['index', 'show']);


        // Cek koneksi database (khusus admin)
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
                    'tabel_barang' => $tabelAda ? 'ada' : 'belum ada',
                    'jumlah_barang' => $jumlahBarang,
                ]);

            } catch (\Exception $e) {

                return response()->json([
                    'status' => 'Koneksi gagal',
                    'pesan' => $e->getMessage(),
                ], 500);

            }

        })->name('cek-koneksi');
    });
    // // Semua pengguna dapat melihat barang
    // Route::get('/barang', [BarangController::class, 'index'])
    //     ->name('barang.index');

    // Route::get('/barang/{barang}', [BarangController::class, 'show'])
    //     ->name('barang.show');


    // // Hanya admin yang dapat mengelola barang
    // Route::middleware('admin')->group(function () {

    //     Route::get('/barang/create', [BarangController::class, 'create'])
    //         ->name('barang.create');

    //     Route::post('/barang', [BarangController::class, 'store'])
    //         ->name('barang.store');

    //     Route::get('/barang/{barang}/edit', [BarangController::class, 'edit'])
    //         ->name('barang.edit');

    //     Route::put('/barang/{barang}', [BarangController::class, 'update'])
    //         ->name('barang.update');

    //     Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])
    //         ->name('barang.destroy');

    // });

    // Katalog Barang
    Route::resource('barang', BarangController::class)
        ->only(['index', 'show']);

    // Data Vendor / Supplier
    Route::resource('suppliers', SupplierController::class)
        ->only(['index', 'show']);

    // Data Zonasi & Rak
    Route::resource('raks', RakController::class)->only(['index']);

    // Data Armada Operasional
    Route::resource('armada', ArmadaController::class)->only(['index']);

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
    Route::middleware('admin')->group(function () {
        Route::resource('raks', RakController::class)->only(['edit', 'update', 'destroy']);

        // Route::resource('suppliers', SupplierController::class);
    });
});

// Route::resource('suppliers', SupplierController::class);

Route::middleware(['auth'])->group(function () {
    Route::resource('suppliers', SupplierController::class);
});

//endpoint API untuk praktikum deployment 
Route::get('/api/barang', function () { return \App\Models\barang::all(); });
