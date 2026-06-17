<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActionLogController;
use App\Models\User;
use App\Models\Category;
use App\Models\Item;

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        $totalUsers = User::count();
        $totalCategories = Category::count();
        $totalItems = Item::count();

        return view('dashboard', compact(
            'totalUsers',
            'totalCategories',
            'totalItems'
        ));
    })->name('dashboard');

    Route::resource('categories', CategoryController::class);
    Route::resource('items', ItemController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/activity-logs', [ActionLogController::class, 'index'])->name('activity-logs.index');
    });
});

require __DIR__ . '/auth.php';
