<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\PestController;
use App\Http\Controllers\AdvisoryController;
use App\Http\Controllers\QueryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LanguageController;

// ─── Language Switcher ────────────────────────────────────────
Route::get('/lang/{lang}', [LanguageController::class, 'switchLang'])->name('lang.switch');

// ─── Public Routes ────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/crops', [CropController::class, 'index'])->name('crops.index');
Route::get('/crops/{id}', [CropController::class, 'show'])->name('crops.show');

Route::get('/pests', [PestController::class, 'index'])->name('pests.index');
Route::get('/pests/{id}', [PestController::class, 'show'])->name('pests.show');

Route::get('/advisory', [AdvisoryController::class, 'index'])->name('advisory.index');
Route::get('/advisory/{id}', [AdvisoryController::class, 'show'])->name('advisory.show');

// ─── Auth Routes ──────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Farmer Routes (auth required, checked inside controller) ─
Route::get('/ask', [QueryController::class, 'create'])->name('queries.create');
Route::post('/ask', [QueryController::class, 'store'])->name('queries.store');
Route::get('/my-queries', [QueryController::class, 'myQueries'])->name('queries.my');

// ─── Admin Routes (role check inside controller) ──────────────
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');

Route::get('/admin/crops', [AdminController::class, 'crops'])->name('admin.crops');
Route::get('/admin/crops/create', [AdminController::class, 'createCrop'])->name('admin.crops.create');
Route::post('/admin/crops', [AdminController::class, 'storeCrop'])->name('admin.crops.store');
Route::get('/admin/crops/{id}/edit', [AdminController::class, 'editCrop'])->name('admin.crops.edit');
Route::post('/admin/crops/{id}', [AdminController::class, 'updateCrop'])->name('admin.crops.update');
Route::get('/admin/crops/{id}/delete', [AdminController::class, 'deleteCrop'])->name('admin.crops.delete');

Route::get('/admin/pests', [AdminController::class, 'pests'])->name('admin.pests');
Route::get('/admin/pests/create', [AdminController::class, 'createPest'])->name('admin.pests.create');
Route::post('/admin/pests', [AdminController::class, 'storePest'])->name('admin.pests.store');

Route::get('/admin/advisory', [AdminController::class, 'advisory'])->name('admin.advisory');
Route::post('/admin/advisory', [AdminController::class, 'storeAdvisory'])->name('admin.advisory.store');

Route::get('/admin/queries', [AdminController::class, 'queries'])->name('admin.queries');
Route::post('/admin/queries/{id}/reply', [AdminController::class, 'replyQuery'])->name('admin.queries.reply');
