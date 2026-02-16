<?php

use App\AI\AIToolRouter;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ToolController;
use App\Http\Controllers\UploadController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::view('/', 'tools.home')->name('home');

Route::get('/search', function (Request $request, AIToolRouter $router) {
    $slug = $router->route($request->string('q')->toString());
    return redirect('/' . $slug);
})->name('search.tools');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::post('/tools/{slug}/upload', UploadController::class)
    ->middleware(['throttle:uploads'])
    ->name('tools.upload');

Route::get('/download', function (Request $request) {
    abort_unless($request->hasValidSignature(), 403);
    return Storage::download($request->string('path')->toString());
})->name('download.file');

Route::get('/{slug}', [ToolController::class, 'show'])->name('tools.show');
