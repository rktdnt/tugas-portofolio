<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminContactMessageController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEducationController;
use App\Http\Controllers\Admin\AdminExperienceController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminProjectController;
use App\Http\Controllers\Admin\AdminSkillController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\WilayahController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/proyek', [PortfolioController::class, 'projects'])->name('projects.index');
Route::get('/api-explorer', [PortfolioController::class, 'apiExplorer'])->name('api.explorer');
Route::get('/kontak', [ContactController::class, 'create'])->name('contact.create');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
Route::get('/wilayah/kota/{provinceId}', [WilayahController::class, 'cities'])->name('wilayah.cities');

Route::redirect('/index.php', '/');
Route::redirect('/proyek.php', '/proyek');
Route::redirect('/kontak.php', '/kontak');

Route::middleware('guest')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [AdminProfileController::class, 'update'])->name('profile.update');

    Route::resource('proyek', AdminProjectController::class)
        ->names('projects')
        ->parameters(['proyek' => 'project'])
        ->except(['show']);

    Route::resource('skill', AdminSkillController::class)
        ->names('skills')
        ->parameters(['skill' => 'skill'])
        ->except(['show']);

    Route::resource('pendidikan', AdminEducationController::class)
        ->names('educations')
        ->parameters(['pendidikan' => 'education'])
        ->except(['show']);

    Route::resource('pengalaman', AdminExperienceController::class)
        ->names('experiences')
        ->parameters(['pengalaman' => 'experience'])
        ->except(['show']);

    Route::get('/pesan', [AdminContactMessageController::class, 'index'])->name('messages.index');
    Route::get('/pesan/{message}', [AdminContactMessageController::class, 'show'])->name('messages.show');
    Route::patch('/pesan/{message}/toggle-read', [AdminContactMessageController::class, 'toggleRead'])->name('messages.toggle-read');
    Route::delete('/pesan/{message}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');
});
