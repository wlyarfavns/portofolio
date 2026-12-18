<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio');
Route::post('/contact', [PortfolioController::class, 'contact'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
Route::get('/link', [LinkController::class, 'index'])->name('link');
Route::get('/resume', [ResumeController::class, 'index'])->name('resume');

Route::get('/blog', [PostController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [PostController::class, 'show'])->name('blog.show');

Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/api/palette', [PortfolioController::class, 'palette'])->name('api.palette');
Route::get('/llms.txt', [SystemController::class, 'llms'])->name('system.llms');
Route::get('/sitemap.xml', [SystemController::class, 'sitemap'])->name('system.sitemap');

Route::feeds();

Route::get('/storage/{path}', function (string $path) {
    $baseDir = realpath(storage_path('app/public'));
    $target = $baseDir ? realpath($baseDir.DIRECTORY_SEPARATOR.$path) : false;

    abort_unless($target && str_starts_with($target, $baseDir.DIRECTORY_SEPARATOR) && is_file($target), 404);

    return response()->file($target, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*');
