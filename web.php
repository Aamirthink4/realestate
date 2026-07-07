<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\Web\BannerController;
use App\Http\Controllers\Admin\Web\AboutUsController;
use App\Http\Controllers\Admin\Web\TestimonialController;
use App\Http\Controllers\Admin\Web\WhyChooseUsController;
use App\Http\Controllers\Admin\Web\BlogController;

use App\Http\Controllers\Admin\Web\ServiceAreaController;
use App\Http\Controllers\Admin\Web\ContactController;
use App\Http\Controllers\Admin\Web\ClientReviewController;
use App\Http\Controllers\Admin\Web\SocialSettingController;
use App\Http\Controllers\Admin\Web\ProductServiceController;
use App\Http\Controllers\Admin\Web\ProductController;

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\BlogWebController;
use App\Http\Controllers\Web\CustomerCommentController;
use App\Http\Controllers\Web\ContactUsController;
use App\Http\Controllers\Web\ProductWebController;
use App\Http\Controllers\Web\CartWebController;
use App\Http\Controllers\Web\ProductCommentController;
use App\Http\Controllers\Web\ProductReviewController;
use App\Http\Controllers\Web\CheckoutWebController;

use App\Http\Controllers\Customer\Auth\LoginController;
use App\Http\Controllers\Customer\Auth\RegisterController;




Route::get('/optimize', function () {
    \Artisan::call('optimize:clear');
    return 'All caches cleared!';
});


Route::get('/clear', function () {
    \Artisan::call('config:clear');
    \Artisan::call('cache:clear');
    \Artisan::call('config:cache');
    return 'Config and cache cleared!';
});

Route::get('storage-link', function () {

    Artisan::call('storage:link');

    return 'Storage link created successfully.';
})->name('storage-link');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('about', [AboutController::class, 'index'])->name('web.about');
Route::get('blog', [BlogWebController::class, 'index'])->name('web.blog');
Route::get('blog/{slug}', [BlogWebController::class, 'show'])->name('web.blog.details');
Route::post('blog/comment', [CustomerCommentController::class, 'store'])->name('blog.comment.store');
Route::get('contact', [ContactUsController::class, 'index'])->name('web.contact');
Route::post('/contact-submit', [ContactUsController::class, 'submit'])->name('web.contact.submit');
Route::get('/product-service/{slug}', [ProductWebController::class, 'index'])->name('productService');
Route::get('/product/{slug}', [ProductWebController::class, 'show'])->name('web.product.details');
Route::post('/product/{id}/comment', [ProductCommentController::class, 'store'])->name('web.product.comment.store');
Route::post('/product/{id}/review', [ProductReviewController::class, 'store'])->name('web.product.review.store');
Route::get('cart', [CartWebController::class, 'index'])->name('web.cart');
Route::post('add-to-cart/{id}', [CartWebController::class, 'add'])->name('web.cart.add');
Route::post('cart/update', [CartWebController::class, 'update'])->name('web.cart.update');
Route::post('cart/ajax-update', [CartWebController::class, 'ajaxUpdate'])->name('web.cart.ajaxUpdate');
Route::get('cart/remove/{id}', [CartWebController::class, 'remove'])->name('web.cart.remove');
Route::post('cart/ajax-remove', [CartWebController::class, 'ajaxRemove'])->name('web.cart.ajaxRemove');
Route::post('cart/ajax-add', [CartWebController::class, 'ajaxAdd'])->name('web.cart.ajaxAdd');
Route::get('checkout', [CheckoutWebController::class, 'index'])->name('web.checkout');
// Route::post('checkout/place', [CheckoutWebController::class, 'placeOrder'])->name('web.checkout.place');
// Route::post('checkout/place', [CheckoutWebController::class, 'placeOrder'])->middleware('auth:customer')->name('web.checkout.place');
Route::post('checkout/auth', [CheckoutWebController::class, 'authCheck'])->name('web.checkout.auth');
Route::post('checkout/place', [CheckoutWebController::class, 'placeOrder'])->name('web.checkout.place');

Route::middleware('auth')->group(function () {

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.layouts.dashboard');
        })->middleware(['auth', 'verified'])->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');

        // Web Routes
        Route::resource('banners', BannerController::class);
        Route::resource('about-us', AboutUsController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('why-choose-us', WhyChooseUsController::class);
        Route::resource('blogs', BlogController::class);
        Route::resource('service-areas', ServiceAreaController::class);
        Route::resource('contacts', ContactController::class);
        Route::resource('client-reviews', ClientReviewController::class);
        Route::resource('product-services', ProductServiceController::class);
        Route::resource('products', ProductController::class);
        Route::get('social-settings', [SocialSettingController::class, 'edit'])->name('social-settings.edit');
        Route::post('social-settings', [SocialSettingController::class, 'update'])->name('social-settings.update');
    });
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::put('/users/update/{id}', [UserController::class, 'update'])->name('user.update');

Route::prefix('customer')->name('customer.')->group(function () {

    Route::get('login', [LoginController::class, 'show'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    Route::get('register', [RegisterController::class, 'show'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});

require __DIR__ . '/auth.php';
