<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VolunfieldController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;
use App\Models\Volunfield;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/form', function () {
    $volunfields = Volunfield::all();
    return view('form', compact('volunfields'));
})->name('form');

Route::get('/donation', function () {
    return view('donation.donation');
})->name('donation');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/signup', function () {
    return view('auth.signup');
})->name('signup');

Route::get('/donasi', [DonationController::class, 'index'])->name('donasi.index');
Route::post('/donasi', [DonationController::class, 'store'])->name('donasi.store');
Route::get('/donasi/{id}/pembayaran', [DonationController::class, 'payment'])->name('donasi.payment');
Route::post('/donasi/{id}/bayar', [DonationController::class, 'markAsPaid'])->name('donasi.paid');

Route::post('/login', [UserController::class, 'loginAuth'])->name('login.auth');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');
Route::post('/signup', [UserController::class, 'register'])->name('signup.register');

Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // data bidang relawan
    Route::prefix('/volunfields')->name('volunfields.')->group(function () {
        Route::get('/', [VolunfieldController::class, 'index'])->name('index');
        Route::get('/create', [VolunfieldController::class, 'create'])->name('create');
        Route::post('/store', [VolunfieldController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [VolunfieldController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [VolunfieldController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [VolunfieldController::class, 'destroy'])->name('delete');
    });

    // data pengguna
    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('delete');
        Route::get('/export', [UserController::class, 'exportExcel'])->name('export');
    });

    //data film
    Route::prefix('campaigns')->name('campaigns.')->group(function () {
        Route::get('/chart', [CampaignController::class, 'chart'])->name('chart');
        Route::get('/', [CampaignController::class, 'index'])->name('index');
        Route::get('/create', [CampaignController::class, 'create'])->name('create');
        Route::post('/store', [CampaignController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [CampaignController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [CampaignController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [CampaignController::class, 'destroy'])->name('delete');
        Route::patch('/actived/{id}', [CampaignController::class, 'actived'])->name('actived');
        Route::get('/export', [CampaignController::class, 'exportExcel'])->name('export');
        Route::get('/trash', [CampaignController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [CampaignController::class, 'restore'])->name('restore');
        Route::delete('/delete-permanent/{id}', [CampaignController::class, 'deletePermanent'])->name('delete_permanent');
        Route::get('/export/pdf', [CampaignController::class, 'exportPdf'])->name('export.pdf');
    });
});

Route::get('/campaigns/list', [CampaignController::class, 'campaignList'])->name('campaigns.list');

Route::middleware('isVolunteer')->prefix('/volunteer')->name('volunteer.')->group(function () {
    Route::get('/dashboard', function () {
        return view('volunteer.dashboard');
    })->name('dashboard');
});
