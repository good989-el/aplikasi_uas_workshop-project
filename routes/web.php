<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkshopController;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi UAS Workshop Project
|--------------------------------------------------------------------------
*/

// --- Halaman Depan / Publik (Tanpa Login) ---
Route::get('/', [PublicController::class, 'index'])->name('frontend.index');

// --- Halaman Fitur Navbar Publik (Disinkronkan dengan View Blade) ---
Route::get('/experience', [PublicController::class, 'experience'])->name('frontend.experience');
Route::get('/projects', [PublicController::class, 'projects'])->name('frontend.projects');
Route::get('/projects/{slug}', [PublicController::class, 'projectDetail'])->name('frontend.projects.show');
Route::get('/about', [PublicController::class, 'about'])->name('frontend.about');
Route::get('/contact', [PublicController::class, 'contact'])->name('frontend.contact');

// --- Halaman Detail Workshop (Publik, Tanpa Login) ---
Route::get('/workshop/{id_workshop}', [PublicController::class, 'showWorkshop'])->name('frontend.workshop.show');

// --- Alur Autentikasi Login & Logout ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- Halaman Kelola Data Backend ---
// CATATAN SEMENTARA: middleware 'auth' DILEPAS supaya tidak ke-logout saat kerja.
// WAJIB dipasang lagi sebelum dikumpulkan, tinggal ganti baris di bawah balik jadi:
// Route::middleware(['auth'])->prefix('admin')->group(function () {
Route::prefix('admin')->group(function () {
    
    // List CRUD Utama Kelola Workshop
    Route::get('/workshop', [WorkshopController::class, 'index'])->name('workshop.index');
    Route::get('/workshop/create', [WorkshopController::class, 'create'])->name('workshop.create');
    Route::post('/workshop', [WorkshopController::class, 'store'])->name('workshop.store');
    Route::get('/workshop/{id}/edit', [WorkshopController::class, 'edit'])->name('workshop.edit');
    Route::put('/workshop/{id}', [WorkshopController::class, 'update'])->name('workshop.update');
    Route::delete('/workshop/{id}', [WorkshopController::class, 'destroy'])->name('workshop.destroy');
    
    // Cetak Laporan PDF
    Route::get('/workshop/export-pdf', [WorkshopController::class, 'exportPdf'])->name('workshop.export_pdf');
});

// --- ROUTE DARURAT: Pembuatan Akun Admin Standard ---
Route::get('/buat-admin-darurat', function() {
    $user = User::where('email', 'admin')->orWhere('email', 'admin@gmail.com')->first();
    if (!$user) {
        $user = new User();
    }
    
    $user->name = 'Administrator';
    $user->email = 'admin'; 
    $user->password = Hash::make('password123');
    $user->save();

    return "Akun admin BERHASIL dibuat murni tanpa menyentuh kolom username!<br><br>" .
           "<b>Data untuk Login:</b><br>" .
           "<b>Username / Email:</b> admin<br>" .
           "<b>Password:</b> password123<br><br>" .
           "Silakan kembali ke halaman <a href='/login'>/login</a>.";
});

// --- ROUTE DARURAT: Isi Data Frontend Otomatis (Perbaikan Path Gambar) ---
Route::get('/isi-data-darurat', function() {
    // Menghapus data workshop lama agar bersih dan tidak duplikat
    Workshop::truncate();

    // Mengisi data ke database dengan path gambar yang sudah diperbaiki (tanpa tulisan 'public/')
    Workshop::create([
        'pembicara'     => 'Eldorado Sinaga',
        'tema'          => 'Full-Stack Developer',
        'lokasi'        => 'Online / Zoom Meeting',
        'tanggal'       => '2026-07-15',
        'penyelenggara' => 'UAS Workshop Team',
        'gambar'        => 'asset/image/Eldorado_Sinaga.jpeg', // Jalur relatif yang benar dari folder public
    ]);

    return "Data profil BERHASIL diperbarui di database dengan path gambar yang benar!<br><br>" .
           "Silakan jalankan ulang rute ini di browser, lalu kembali ke: <a href='/'>Halaman Utama</a>";
});