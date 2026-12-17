<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ClientsController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\ProjectsController;
use App\Http\Controllers\Frontend\PublicationsController;
use App\Http\Controllers\Frontend\SectorsController;
use App\Http\Controllers\Frontend\ServicesController;
use App\Http\Controllers\Frontend\TeamController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public website
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [ServicesController::class, 'index'])->name('services');
Route::get('/sectors', [SectorsController::class, 'index'])->name('sectors');
Route::get('/projects', [ProjectsController::class, 'index'])->name('projects');
Route::get('/clients', [ClientsController::class, 'index'])->name('clients');
Route::get('/team', [TeamController::class, 'index'])->name('team');
Route::get('/publications', [PublicationsController::class, 'index'])->name('publications');
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Signed-in users land on the admin panel (admins) or the homepage.
Route::get('/dashboard', function () {
    return auth()->user()?->is_admin
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin panel: only users flagged is_admin.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    $controllers = [
        'services' => \App\Http\Controllers\Admin\ServiceController::class,
        'sectors' => \App\Http\Controllers\Admin\SectorController::class,
        'projects' => \App\Http\Controllers\Admin\ProjectController::class,
        'clients' => \App\Http\Controllers\Admin\ClientController::class,
        'team' => \App\Http\Controllers\Admin\TeamMemberController::class,
        'publications' => \App\Http\Controllers\Admin\PublicationController::class,
        'news' => \App\Http\Controllers\Admin\NewsController::class,
        'events' => \App\Http\Controllers\Admin\EventController::class,
        'gallery' => \App\Http\Controllers\Admin\GalleryController::class,
    ];

    foreach ($controllers as $resource => $controller) {
        Route::resource($resource, $controller);
    }

    // Remaining resources use the generic controller directly.
    foreach (['testimonials', 'statistics', 'publication-categories', 'gallery-categories', 'project-categories', 'inquiries'] as $resource) {
        Route::resource($resource, ResourceController::class);
    }
});

require __DIR__.'/auth.php';
