<?php

use App\Http\Controllers\Frontend\LeadController;
use App\Http\Controllers\Frontend\PostController;
use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'home'])->name('home');
Route::get('/blog', [PostController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/data', [PostController::class, 'blogData'])->name('blog.data');
// Blog posts now live at the root (/{slug}), resolved by the catch-all
// below — it already matches post_type 'blogs' the same as 'page'. This
// old /blog/{slug} path just 301s any existing links to the new URL.
Route::get('/blog/{slug}', fn (string $slug) => redirect('/' . $slug, 301))->name('blog.show');
Route::get('/category/{slug}', [PostController::class, 'categoryShow'])->name('category.show');
Route::post('/enquiry', [LeadController::class, 'store'])->middleware('throttle:10,1')->name('lead.store');
Route::get('/thank-you', fn () => view('frontend.thank-you'))->name('thank-you');
Route::get('/image_processor', [ImageController::class, 'process'])->name('image_processor');

use App\Http\Controllers\Frontend\SitemapController;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.xml');
Route::get('/sitemap', [SitemapController::class, 'index'])->name('sitemap');

// Catch-all page resolver — must stay last. Excludes admin/* so the backend
// routes (routes/backend.php, prefix `admin`) are never swallowed by this.
if (request()->segment(1) !== 'admin') {
    Route::get('/{any}', [PostController::class, 'show'])->where('any', '.*')->name('frontend.page');
}
