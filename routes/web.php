<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Admin\PortfolioAdminController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\FacebookAuthController;

require __DIR__.'/public-site.php';

Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');


// Google & Facebook Login (auth group ke BAHAR)
Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
});
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');
Route::get('/auth/facebook/redirect', [FacebookAuthController::class, 'redirect'])->name('facebook.redirect');
Route::get('/auth/facebook/callback', [FacebookAuthController::class, 'callback'])->name('facebook.callback');


// OTHER ROUTES
Route::middleware('auth')->group(function () {
    Route::get('/media/{media}/{conversion?}', [MediaController::class, 'show'])
        ->name('media.show');

    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->middleware('verified')->name('dashboard');

    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);

    // Portfolio Management CRUD Routes
    Route::prefix('admin/portfolio')->name('admin.portfolio.')->group(function () {
        Route::get('/', [PortfolioAdminController::class, 'index'])->name('index');
        Route::post('/profile', [PortfolioAdminController::class, 'updateProfile'])->name('profile.update');
        
        // Skills
        Route::post('/skills', [PortfolioAdminController::class, 'storeSkill'])->name('skills.store');
        Route::put('/skills/{id}', [PortfolioAdminController::class, 'updateSkill'])->name('skills.update');
        Route::delete('/skills/{id}', [PortfolioAdminController::class, 'deleteSkill'])->name('skills.delete');
        
        // Projects
        Route::post('/projects', [PortfolioAdminController::class, 'storeProject'])->name('projects.store');
        Route::put('/projects/{id}', [PortfolioAdminController::class, 'updateProject'])->name('projects.update');
        Route::delete('/projects/{id}', [PortfolioAdminController::class, 'deleteProject'])->name('projects.delete');
        
        // Experiences
        Route::post('/experiences', [PortfolioAdminController::class, 'storeExperience'])->name('experiences.store');
        Route::put('/experiences/{id}', [PortfolioAdminController::class, 'updateExperience'])->name('experiences.update');
        Route::delete('/experiences/{id}', [PortfolioAdminController::class, 'deleteExperience'])->name('experiences.delete');
        
        // Services
        Route::post('/services', [PortfolioAdminController::class, 'storeService'])->name('services.store');
        Route::put('/services/{id}', [PortfolioAdminController::class, 'updateService'])->name('services.update');
        Route::delete('/services/{id}', [PortfolioAdminController::class, 'deleteService'])->name('services.delete');
        
        // Educations
        Route::post('/educations', [PortfolioAdminController::class, 'storeEducation'])->name('educations.store');
        Route::put('/educations/{id}', [PortfolioAdminController::class, 'updateEducation'])->name('educations.update');
        Route::delete('/educations/{id}', [PortfolioAdminController::class, 'deleteEducation'])->name('educations.delete');
        
        // Certifications
        Route::post('/certifications', [PortfolioAdminController::class, 'storeCertification'])->name('certifications.store');
        Route::put('/certifications/{id}', [PortfolioAdminController::class, 'updateCertification'])->name('certifications.update');
        Route::delete('/certifications/{id}', [PortfolioAdminController::class, 'deleteCertification'])->name('certifications.delete');
        
        // Testimonials
        Route::post('/testimonials', [PortfolioAdminController::class, 'storeTestimonial'])->name('testimonials.store');
        Route::put('/testimonials/{id}', [PortfolioAdminController::class, 'updateTestimonial'])->name('testimonials.update');
        Route::delete('/testimonials/{id}', [PortfolioAdminController::class, 'deleteTestimonial'])->name('testimonials.delete');
        
        // Messages
        Route::patch('/messages/{id}/read', [PortfolioAdminController::class, 'markMessageRead'])->name('messages.read');
        Route::delete('/messages/{id}', [PortfolioAdminController::class, 'deleteMessage'])->name('messages.delete');
    });

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity.index');
    Route::get('/activity-logs/{id}', [ActivityLogController::class, 'show'])->name('activity.show');
    Route::delete('/activity-logs/{id}', [ActivityLogController::class, 'destroy'])->name('activity.destroy');
    Route::delete('/activity-logs-clear', [ActivityLogController::class, 'clearAll'])->name('activity.clear');
    Route::get('/api/activities/{module}/{id}', [ActivityLogController::class, 'getLogs']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
