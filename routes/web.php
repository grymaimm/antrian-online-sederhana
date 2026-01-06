<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\UserAntrianController;
use App\Models\Antrian;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// LOGIN ADMIN
Route::get('/admin/login', [AdminAuthController::class, 'loginForm']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::get('/admin/logout', [AdminAuthController::class, 'logout']);

// ADMIN PANEL
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [AntrianController::class, 'index']);
    Route::post('/admin/next', [AntrianController::class, 'next']);
    Route::post('/admin/prev', [AntrianController::class, 'prev']);
    Route::post('/admin/clear', [AntrianController::class, 'clear']);
});

// ANTRIAN
Route::get('/', [UserAntrianController::class, 'index']);
Route::post('/antrian/ambil', [UserAntrianController::class, 'ambil']);
Route::get('/api/antrian', function () {
    $today = Carbon::today()->toDateString();

    return response()->json([
        'current' => Antrian::where('tanggal', $today)
            ->where('status', 'dipanggil')
            ->first(),
        'list' => Antrian::where('tanggal', $today)
            ->orderBy('id')
            ->get()
    ]);
});
