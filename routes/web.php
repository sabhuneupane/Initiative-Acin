<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ServicesController;
use App\Http\Controllers\Frontend\SectorsController;
use App\Http\Controllers\Frontend\ProjectsController;
use App\Http\Controllers\Frontend\ClientsController;
use App\Http\Controllers\Frontend\TeamController;
use App\Http\Controllers\Frontend\PublicationsController;
use App\Http\Controllers\Frontend\NewsController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Frontend\ContactController;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/about', [AboutController::class,'index'])->name('about');
Route::get('/services', [ServicesController::class,'index'])->name('services');
Route::get('/sectors', [SectorsController::class,'index'])->name('sectors');
Route::get('/projects', [ProjectsController::class,'index'])->name('projects');
Route::get('/clients', [ClientsController::class,'index'])->name('clients');
Route::get('/team', [TeamController::class,'index'])->name('team');
Route::get('/publications', [PublicationsController::class,'index'])->name('publications');
Route::get('/news', [NewsController::class,'index'])->name('news');
Route::get('/gallery', [GalleryController::class,'index'])->name('gallery');
Route::get('/contact', [ContactController::class,'index'])->name('contact');
Route::post('/contact', [ContactController::class,'store'])->name('contact.store');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SectorController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\PublicationController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class,'index'])->name('dashboard');
    Route::resource('company-profile', CompanyProfileController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('sectors', SectorController::class);
    Route::resource('projects', ProjectController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('team', TeamMemberController::class);
    Route::resource('publications', PublicationController::class);
    Route::resource('news', AdminNewsController::class);
    Route::resource('events', EventController::class);
    Route::resource('gallery', AdminGalleryController::class);
});

require __DIR__.'/auth.php';
Route::post('/contact', [App\Http\Controllers\Frontend\ContactController::class,'store'])->name('contact.store');
