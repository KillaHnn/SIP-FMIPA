<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuratCutiController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratKetAktifController;
use App\Http\Controllers\SuratKeteranganController;
use App\Http\Controllers\SuratMagangController;
use App\Http\Controllers\SuratPengunduranMhsController;
use App\Http\Controllers\SuratPerpanjangMSController;
use App\Http\Controllers\SuratRekomendasiKampusMengajarController;
use App\Http\Controllers\SuratTunjanganController;
use App\Http\Controllers\TemplateSuratController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WelcomeController;
use App\Http\Middleware\IsLogout;
use App\Http\Middleware\IsLogin;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsDept;
use App\Http\Middleware\IsFk;
use App\Http\Middleware\IsUser;
use App\Models\SuratKeterangan;
use App\Models\SuratTunjangan;
use Illuminate\Support\Facades\Auth;
use Mews\Captcha\Captcha;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Route::middleware([IsLogout::class])->group(function () {
//     Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
//     Route::post('/login', [AuthController::class, 'login']);
// });

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('captcha/{config?}', function ($config = 'default') {
	return captcha($config);
	});

Route::middleware([IsLogin::class])->group(function () {
    Route::get('/logout', function () {
Route::get('captcha/{config?}', function ($config = 'default') {
    return captcha($config);
});        Auth::logout();
        return redirect()->route('welcome');
    })->name('logout');

    Route::middleware([IsAdmin::class])->group(function () {
        Route::get('/admin', function () {
            return view('LandingPage');
        })->name('admin');
        Route::get('/admin/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
        Route::prefix('daftar-user')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('daftar-user.index');
            Route::get('/create', [UserController::class, 'create'])->name('daftar-user.create');
            Route::post('/store', [UserController::class, 'store'])->name('daftar-user.store');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('daftar-user.edit');
            Route::put('/{id}/update', [UserController::class, 'update'])->name('daftar-user.update');
            Route::delete('/{id}/destroy', [UserController::class, 'destroy'])->name('daftar-user.destroy');
        });
        Route::prefix('template-surat')->group(function () {
            Route::get('/', [TemplateSuratController::class, 'index'])->name('template-surat.index');
            Route::get('/create', [TemplateSuratController::class, 'create'])->name('template-surat.create');
            Route::post('/store', [TemplateSuratController::class, 'store'])->name('template-surat.store');
            Route::get('/{id}/edit', [TemplateSuratController::class, 'edit'])->name('template-surat.edit');
            Route::put('/{id}/update', [TemplateSuratController::class, 'update'])->name('template-surat.update');
            Route::delete('/{id}/destroy', [TemplateSuratController::class, 'destroy'])->name('template-surat.destroy');
        });
        Route::prefix('content-welcome')->group(function () {
            Route::get('/', [WelcomeController::class, 'indexAdmin'])->name('content-welcome.index');
            Route::get('/create', [WelcomeController::class, 'create'])->name('content-welcome.create');
            Route::post('/store', [WelcomeController::class, 'store'])->name('content-welcome.store');
            Route::get('/{id}/edit', [WelcomeController::class, 'edit'])->name('content-welcome.edit');
            Route::put('/{id}/update', [WelcomeController::class, 'update'])->name('content-welcome.update');
            Route::delete('/{id}/destroy', [WelcomeController::class, 'destroy'])->name('content-welcome.destroy');
        });
    });

    Route::middleware([IsUser::class])->group(function () {
        Route::get('/user/dashboard', function () {
            return view('user.dashboard');
        })->name('user.dashboard');
        Route::prefix('surat/tunjangan')->group(function () {
            Route::get('/', [SuratTunjanganController::class, 'index'])->name('surat.tunjangan.index');
            Route::get('/create', [SuratTunjanganController::class, 'create'])->name('surat.tunjangan.create');
            Route::post('/store', [SuratTunjanganController::class, 'store'])->name('surat.tunjangan.store');
        });
        Route::prefix('surat/keterangan')->group(function () {
            Route::get('/', [SuratKeteranganController::class, 'index'])->name('surat.keterangan.index');
            Route::get('/create', [SuratKeteranganController::class, 'create'])->name('surat.keterangan.create');
            Route::post('/store', [SuratKeteranganController::class, 'store'])->name('surat.keterangan.store');
        });
        Route::prefix('surat/cuti')->group(function () {
            Route::get('/', [SuratCutiController::class, 'index'])->name('surat.cuti.index');
            Route::get('/create', [SuratCutiController::class, 'create'])->name('surat.cuti.create');
            Route::post('/store', [SuratCutiController::class, 'store'])->name('surat.cuti.store');
        });
        Route::prefix('surat/perpanjang')->group(function () {
            Route::get('/', [SuratPerpanjangMSController::class, 'index'])->name('surat.perpanjang.index');
            Route::get('/create', [SuratPerpanjangMSController::class, 'create'])->name('surat.perpanjang.create');
            Route::post('/store', [SuratPerpanjangMSController::class, 'store'])->name('surat.perpanjang.store');
        });
        Route::prefix('surat/pengunduran')->group(function () {
            Route::get('/', [SuratPengunduranMhsController::class, 'index'])->name('surat.pengunduran.index');
            Route::get('/create', [SuratPengunduranMhsController::class, 'create'])->name('surat.pengunduran.create');
            Route::post('/store', [SuratPengunduranMhsController::class, 'store'])->name('surat.pengunduran.store');
        });
        Route::prefix('surat/ketAktif')->group(function () {
            Route::get('/', [SuratKetAktifController::class, 'index'])->name('surat.ketAktif.index');
            Route::get('/create', [SuratKetAktifController::class, 'create'])->name('surat.ketAktif.create');
            Route::post('/store', [SuratKetAktifController::class, 'store'])->name('surat.ketAktif.store');
            // route untuk get data dari surat cuti  
            Route::get('/get-data-cuti/{nim}', [SuratKetAktifController::class, 'getDataCuti'])->name('surat.ketAktif.getDataCuti');
        });
        Route::prefix('surat/rekomenMagang')->group(function () {
            Route::get('/', [SuratMagangController::class, 'index'])->name('surat.rekomenMagang.index');
            Route::get('/create', [SuratMagangController::class, 'create'])->name('surat.rekomenMagang.create');
            Route::post('/store', [SuratMagangController::class, 'store'])->name('surat.rekomenMagang.store');
        });
        Route::prefix('surat/KampusMengajar')->group(function () {
            Route::get('/', [SuratRekomendasiKampusMengajarController::class, 'index'])->name('surat.kampusMengajar.index');
            Route::get('/create', [SuratRekomendasiKampusMengajarController::class, 'create'])->name('surat.kampusMengajar.create');
            Route::post('/store', [SuratRekomendasiKampusMengajarController::class, 'store'])->name('surat.kampusMengajar.store');
        });
    });

    Route::middleware([IsFk::class])->group(function () {
        Route::get('/fakultas', function () {
            return view('LandingPage');
        })->name('fakultas');

        Route::get('/fakultas/dashboard', function () {
            return view('fakultas.dashboard');
        })->name('fakultas.dashboard');

        Route::prefix('registrasi')->group(function () {
            Route::prefix('surat_keluar')->group(function () {
                Route::get('/', [SuratKeluarController::class, 'index'])->name('fakultas.surat_keluar.index');
                Route::get('/add', [SuratKeluarController::class, 'add'])->name('fakultas.surat_keluar.add');
                Route::get('/add/SK-Dekan', [SuratKeluarController::class, 'addSKDekan'])->name('fakultas.surat_keluar.addSKDekan');
                Route::post('/store', [SuratKeluarController::class, 'store'])->name('fakultas.surat_keluar.store');
            });
        });

        Route::prefix('layananS1')->group(function () {
            Route::prefix('tunjanganAnak')->group(function () {
                Route::get('/', [SuratTunjanganController::class, 'GetDataFakultas'])->name('fakultas.tunjanganAnak.index');
                Route::get('/show-data/{id}', [SuratTunjanganController::class, 'showSuratTunjangan'])->name('fakultas.tunjanganAnak.show');
                Route::put('/fakultas/tunjanganAnak/{id}', [SuratTunjanganController::class, 'update'])->name('fakultas.tunjanganAnak.update');
            });
            Route::prefix('suratKeterangan')->group(function () {
                Route::get('/', [SuratKeteranganController::class, 'GetDataFakultas'])->name('fakultas.suratKeterangan.index');
                Route::get('/show-data/{id}', [SuratKeteranganController::class, 'showSuratKeterangan'])->name('fakultas.suratKeterangan.show');
                Route::put('/fakultas/suratKeterangan/{id}', [SuratKeteranganController::class, 'update'])->name('fakultas.suratKeterangan.update');
            });
            Route::prefix('suratCuti')->group(function () {
                Route::get('/', [SuratCutiController::class, 'GetDataFakultas'])->name('fakultas.suratCuti.index');
                Route::get('/show-data/{id}', [SuratCutiController::class, 'showSuratCuti'])->name('fakultas.suratCuti.show');
                Route::put('/fakultas/suratCuti/{id}', [SuratCutiController::class, 'update'])->name('fakultas.suratCuti.update');
            });
            Route::prefix('perpanjangMS')->group(function () {
                Route::get('/', [SuratPerpanjangMSController::class, 'GetDataFakultas'])->name('fakultas.perpanjangMS.index');
                Route::get('/show-data/{id}', [SuratPerpanjangMSController::class, 'showSuratPerpanjang'])->name('fakultas.perpanjangMS.show');
                Route::put('/fakultas/perpanjangMS/{id}', [SuratPerpanjangMSController::class, 'update'])->name('fakultas.perpanjangMS.update');
            });
            Route::prefix('pengunduranMhs')->group(function () {
                Route::get('/', [SuratPengunduranMhsController::class, 'GetDataFakultas'])->name('fakultas.pengunduranMhs.index');
                Route::get('/show-data/{id}', [SuratPengunduranMhsController::class, 'showSuratPengunduran'])->name('fakultas.pengunduranMhs.show');
                Route::put('/fakultas/pengunduranMhs/{id}', [SuratPengunduranMhsController::class, 'update'])->name('fakultas.pengunduranMhs.update');
            });
            Route::prefix('ketAktif')->group(function () {
                Route::get('/', [SuratKetAktifController::class, 'GetDataFakultas'])->name('fakultas.ketAktif.index');
                Route::get('/show-data/{id}', [SuratKetAktifController::class, 'showSuratKetAktif'])->name('fakultas.ketAktif.show');
                Route::put('/fakultas/ketAktif/{id}', [SuratKetAktifController::class, 'update'])->name('fakultas.ketAktif.update');
            });
            Route::prefix('rekomenMagang')->group(function () {
                Route::get('/', [SuratMagangController::class, 'GetDataFakultas'])->name('fakultas.rekomenMagang.index');
                Route::get('/show-data/{id}', [SuratMagangController::class, 'showSuratMagang'])->name('fakultas.rekomenMagang.show');
                Route::put('/fakultas/rekomenMagang/{id}', [SuratMagangController::class, 'update'])->name('fakultas.rekomenMagang.update');
            });
            Route::prefix('kampusMengajar')->group(function () {
                Route::get('/', [SuratRekomendasiKampusMengajarController::class, 'GetDataFakultas'])->name('fakultas.kampusMengajar.index');
                Route::get('/show-data/{id}', [SuratRekomendasiKampusMengajarController::class, 'showSuratKampusMengajar'])->name('fakultas.kampusMengajar.show');
                Route::put('/fakultas/kampusMengajar/{id}', [SuratRekomendasiKampusMengajarController::class, 'update'])->name('fakultas.kampusMengajar.update');
            });
        });

        Route::get('/template-surat/download', [TemplateSuratController::class, 'downloadSurat'])->name('template-surat.download');
    });

    Route::middleware([IsDept::class])->group(function () {
        Route::get('/departemen/dashboard', function () {
            return view('departemen.dashboard');
        })->name('departemen.dashboard');
    });
});

// admin route
