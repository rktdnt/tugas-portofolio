<?php

use App\Http\Controllers\Api\PortfolioApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('')->name('api.')->group(function (): void {
    Route::get('/portfolio', [PortfolioApiController::class, 'summary'])->name('portfolio');
    Route::get('/profile', [PortfolioApiController::class, 'profile'])->name('profile');
    Route::get('/projects', [PortfolioApiController::class, 'projects'])->name('projects.index');
    Route::get('/projects/{project}', [PortfolioApiController::class, 'showProject'])->name('projects.show');
    Route::get('/skills', [PortfolioApiController::class, 'skills'])->name('skills.index');
    Route::get('/educations', [PortfolioApiController::class, 'educations'])->name('educations.index');
    Route::get('/experiences', [PortfolioApiController::class, 'experiences'])->name('experiences.index');
    Route::post('/contact', [PortfolioApiController::class, 'storeContact'])->name('contact.store');
});
