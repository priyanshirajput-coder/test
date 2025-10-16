<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ImportController;

Route::resource('categories', CategoryController::class);
Route::resource('blogs', BlogController::class);

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/upload-test', function (Illuminate\Http\Request $request) {
    return $request->hasFile('image') ? 'File uploaded ✅' : 'No file uploaded ❌';
});
Route::get('/php-info', function () {
    phpinfo();
});
Route::get('/blogs/data', [BlogController::class, 'getData'])->name('blogs.index.data');
Route::get('/get-subcategories/{category_id}', function ($category_id) {
    return \App\Models\Category::where('parent_id', $category_id)->get();
});
Route::view('/importcsv','importcsv');
Route::view('/import', 'import');
Route::post('/import/preview', [ImportController::class, 'preview'])->name('import.preview');
Route::post('/import/process', [ImportController::class, 'process'])->name('import.process');

require __DIR__.'/auth.php';
