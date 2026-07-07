<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\Web\BannerController;
use App\Http\Controllers\Admin\Web\TestimonialController;
use App\Http\Controllers\Admin\Web\WhyChooseUsController;
use App\Http\Controllers\Admin\Web\BlogController;

use App\Http\Controllers\Admin\Web\ServiceAreaController;
use App\Http\Controllers\Admin\Web\ContactController;
use App\Http\Controllers\Admin\Web\ClientReviewController;
use App\Http\Controllers\Admin\Web\SocialSettingController;
use App\Http\Controllers\Admin\Web\ProductServiceController;
use App\Http\Controllers\Admin\Web\ProductController;
use App\Http\Controllers\Admin\Web\CustomerController;
use App\Http\Controllers\Admin\Web\CustomerOrderController;
use App\Http\Controllers\Admin\Web\CountryController;
use App\Http\Controllers\Admin\Web\StateController;
use App\Http\Controllers\Admin\Web\CityController;
use App\Http\Controllers\Admin\Web\AreaController;
use App\Http\Controllers\Admin\Web\PropertyController;
use App\Http\Controllers\Admin\Web\AboutUsController;
use App\Http\Controllers\Admin\Web\AmenityController;
use App\Http\Controllers\Admin\Web\PropertyImageController;
use App\Http\Controllers\Admin\Web\PropertyVideoController;
use App\Http\Controllers\Admin\Web\SellerPropertyController;
use App\Http\Controllers\Admin\Web\UserPlanController;
use App\Http\Controllers\Admin\Web\PropertyLeadController;
use App\Http\Controllers\Admin\Web\UserActivityController;


use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutUsWebController;
use App\Http\Controllers\Frontend\MissionVisionWebController;
use App\Http\Controllers\Frontend\ListingWebController;
use App\Http\Controllers\Frontend\ContactUsWebController;
use App\Http\Controllers\Frontend\PropertyWebController;
use App\Http\Controllers\Frontend\PropertyInquiryController;
use App\Http\Controllers\Frontend\SubscriptionController;
use App\Http\Controllers\Frontend\PlanController;
use App\Http\Controllers\Frontend\ModifyProfileController;
use App\Http\Controllers\Frontend\ForgotPasswordController;
use App\Http\Controllers\Frontend\PropertyMenuController;


use App\Http\Controllers\Web\BlogWebController;
use App\Http\Controllers\Web\CustomerCommentController;
use App\Http\Controllers\Web\ProductWebController;
use App\Http\Controllers\Web\CartWebController;
use App\Http\Controllers\Web\ProductCommentController;
use App\Http\Controllers\Web\ProductReviewController;
use App\Http\Controllers\Web\CheckoutWebController;
use App\Http\Controllers\Web\CustomerAddressController;


use App\Http\Controllers\Web\ActivityWebController;
use App\Http\Controllers\Customer\Auth\LoginController;
use App\Http\Controllers\Customer\Auth\RegisterController;

use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\UserDashboardController;
use App\Http\Controllers\Frontend\PostPropertyController;
use App\Http\Controllers\Frontend\OwnerOtpController;
use App\Http\Controllers\Frontend\ActivityController;
use App\Models\MissionVision;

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

/*------------------Web routes---------------------*/
Route::get('/my-activity', [ActivityWebController::class, 'index'])
    ->name('my.activity');
Route::get('/', [HomeController::class, 'index'])->name('frontend.home');
Route::get('about-Us', [AboutUsWebController::class, 'index'])->name('frontend.about');
Route::get('mission', [MissionVisionWebController::class, 'index'])->name('frontend.mission');
Route::get('contact', [ContactUsWebController::class, 'index'])->name('frontend.contact');
Route::post('/contact-submit', [ContactUsWebController::class, 'submit'])->name('frontend.contact.submit');
Route::post('/contact-store', [ContactUsWebController::class, 'store'])->name('contact.store');
Route::get('listings', [ListingWebController::class, 'index'])->name('frontend.listings');
Route::get('/property/{slug}', [ListingWebController::class,'show'])->name('property.detail');
Route::get('/properties', [HomeController::class, 'allProperties'])->name('frontend.properties.index');
Route::get('/property/{slug}', [HomeController::class, 'propertyDetails'])->name('frontend.property.details');
Route::get('/properties/search', [HomeController::class, 'index'])->name('frontend.properties.search');
Route::post('/property-inquiry', [PropertyInquiryController::class, 'store'])->name('property.inquiry.store');
// Route::get('property-details', [PropertyWebController::class, 'propertyDetails'])->name('frontend.property.details');
Route::post('/otp/resend', [PropertyInquiryController::class, 'resend'])->name('otp.resend');
Route::get('/get-cities/{state_id}', [HomeController::class, 'getCities'])->name('frontend.get.cities');
Route::get('/get-areas/{city_id}', [HomeController::class, 'getAreas'])->name('frontend.get.areas');
Route::get('/get-address-suggestions', [HomeController::class, 'getAddressSuggestions'])
    ->name('frontend.get.address.suggestions');
    Route::get('/my-activity', [ActivityController::class, 'index'])->name('my.activity');
Route::get('/load-more-viewed', [ActivityController::class, 'loadMoreViewed'])
    ->name('load.more.viewed');
Route::post('/shortlist/toggle', [ActivityController::class, 'toggleShortlist'])
    ->name('shortlist.toggle');
Route::get('/properties', [PropertyMenuController::class, 'index'])
    ->name('frontend.properties.index');


Route::post('/property//send-otp', [PropertyInquiryController::class, 'sendOtp'])->name('otp.send');
Route::post('/property/verify-otp', [PropertyInquiryController::class, 'verifyOtp'])->name('otp.verify');
Route::get('/subscription', [SubscriptionController::class, 'plans'])->name('subscription.plans');
Route::post('/subscription/activate', [SubscriptionController::class, 'activate'])->name('subscription.activate');


Route::get('blog', [BlogWebController::class, 'index'])->name('web.blog');
Route::get('blog/{slug}', [BlogWebController::class, 'show'])->name('web.blog.details');
Route::post('blog/comment', [CustomerCommentController::class, 'store'])->name('blog.comment.store');
Route::get('/product-service/{slug}', [ProductWebController::class, 'index'])->name('productService');
Route::get('/product/{slug}', [ProductWebController::class, 'show'])->name('web.product.details');
Route::post('/product/{id}/comment', [ProductCommentController::class, 'store'])->name('web.product.comment.store');
Route::post('/product/{id}/review', [ProductReviewController::class, 'store'])->name('web.product.review.store');
Route::post('/buy-now', [ProductWebController::class, 'buyNowStore'])->name('buy.now.submit');
Route::get('cart', [CartWebController::class, 'index'])->name('web.cart');
Route::post('add-to-cart/{id}', [CartWebController::class, 'add'])->name('web.cart.add');
Route::post('cart/update', [CartWebController::class, 'update'])->name('web.cart.update');
Route::post('cart/ajax-update', [CartWebController::class, 'ajaxUpdate'])->name('web.cart.ajaxUpdate');
Route::get('cart/remove/{id}', [CartWebController::class, 'remove'])->name('web.cart.remove');
Route::post('cart/ajax-remove', [CartWebController::class, 'ajaxRemove'])->name('web.cart.ajaxRemove');
Route::post('cart/ajax-add', [CartWebController::class, 'ajaxAdd'])->name('web.cart.ajaxAdd');
Route::get('checkout', [CheckoutWebController::class, 'index'])->name('web.checkout');
Route::post('checkout/auth', [CheckoutWebController::class, 'authCheck'])->name('web.checkout.auth');
Route::post('checkout/place', [CheckoutWebController::class, 'placeOrder'])->name('web.checkout.place');
Route::post('/customer/address/store', [CustomerAddressController::class, 'store'])
    ->middleware('auth:customer')
    ->name('customer.address.store');
Route::post('/customer/address/delete', [CustomerAddressController::class, 'destroy'])->name('customer.address.delete');
Route::get('/customer/address/{id}/edit', [CustomerAddressController::class, 'edit'])->name('customer.address.edit');
Route::put('/customer/address/{id}', [CustomerAddressController::class, 'update'])->name('customer.address.update');
Route::post('/customer/address/set-default', [CustomerAddressController::class, 'setDefault'])->name('customer.address.setDefault');
Route::get('/address/{id}/edit', [CustomerAddressController::class, 'edit'])->name('web.address.edit');
Route::post('/address/{id}/update', [CustomerAddressController::class, 'update'])->name('web.address.update');

//Connect to owner
Route::post('/owner/send-otp', [OwnerOtpController::class, 'send'])->name('owner_otp.send');
Route::post('/owner/verify-otp', [OwnerOtpController::class, 'verify'])->name('owner_otp.verify');

/*------------------End Web routes---------------------*/



Route::middleware('auth')->group(function () {

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.layouts.dashboard');
        })->middleware(['auth', 'verified'])->name('dashboard');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::resource('customers', CustomerController::class);
        Route::resource('customer-orders', CustomerOrderController::class);
        Route::get('customer-order-forms', [CustomerOrderController::class, 'buyNowOrder'])->name('customer-order-forms');

        // Web Routes
        Route::get('get-cities/{state}', [CityController::class, 'getCities'])
            ->name('get.cities');
        Route::get('/properties/search', [PropertyController::class, 'search'])->name('properties.search');
        Route::get('/get-areas/{city}', [CityController::class, 'getAreas']);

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
        Route::resource('country', CountryController::class);
        Route::resource('states', StateController::class);
        Route::resource('cities', CityController::class);
        Route::resource('areas', AreaController::class);
        Route::resource('properties', PropertyController::class);
        Route::resource('amenities', AmenityController::class);
        Route::resource('property-images', PropertyImageController::class);
        Route::resource('property-videos', PropertyVideoController::class);
        Route::resource('userplans', UserPlanController::class);
        Route::get('property-leads', [PropertyLeadController::class, 'index'])->name('property-leads.index');

        Route::get('social-settings', [SocialSettingController::class, 'edit'])->name('social-settings.edit');
        Route::post('social-settings', [SocialSettingController::class, 'update'])->name('social-settings.update');
        Route::delete('properties/{property}/image/{image}', [PropertyController::class, 'deleteImage'])->name('properties.image.delete');

        Route::get('/seller-properties', [SellerPropertyController::class, 'index'])
            ->name('seller.properties');

        Route::post('/seller-properties/{property}/status', [SellerPropertyController::class, 'changeStatus'])
            ->name('seller.properties.status');

             Route::get('/activity/recent', [UserActivityController::class, 'recent'])->name('activity.recent');

        Route::get('/activity/viewed', [UserActivityController::class, 'viewed'])->name('activity.viewed');

        Route::get('/activity/shortlisted', [UserActivityController::class, 'shortlisted'])->name('activity.shortlisted');
    });
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::put('/users/update/{id}', [UserController::class, 'update'])->name('user.update');



Route::middleware('guest:customer')->group(function () {

    Route::get('customer/login', [AuthController::class, 'showLoginForm'])
        ->name('customer.login');

    Route::post('/send-otp', [AuthController::class, 'sendOtp'])
        ->name('auth.sendOtp');

    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
        ->name('auth.verifyOtp');
});
Route::get('/password/forgot', [ModifyProfileController::class, 'forgot'])
    ->name('forgot');

Route::post('/password/send-otp', [ModifyProfileController::class, 'sendOtp'])
    ->name('forgot.sendOtp');

Route::post('/password/verify-otp', [ModifyProfileController::class, 'verifyOtp'])
    ->name('forgot.verifyOtp');

Route::post('/password/reset', [ModifyProfileController::class, 'resetPassword'])
    ->name('forgot.reset');
    Route::post('/password/send-otp', [ForgotPasswordController::class, 'sendOtp'])->name('forgot.sendOtp');

Route::post('/password/verify-otp', [ForgotPasswordController::class, 'verifyOtp'])->name('forgot.verifyOtp');

Route::post('/password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('forgot.reset');
Route::middleware('auth.customer')->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('customer.dashboard');

    Route::get('/customer/listing', [UserDashboardController::class, 'listing'])->name('customer.listing');
    Route::get('/customer/properties', [UserDashboardController::class, 'properties'])->name('customer.properties');

    Route::post('/customer/logout', [AuthController::class, 'logout'])
        ->name('customer.logout');
    Route::get('/profile/edit', [ModifyProfileController::class, 'edit'])->name('modifyprofile.edit');

    Route::post('/profile/update', [ModifyProfileController::class, 'update'])->name('modifyprofile.update');


    Route::middleware('check.plan.limit')->group(function () {

        Route::get('/submit-property', [PostPropertyController::class, 'create'])
            ->name('property.create');

        Route::post('/submit-property', [PostPropertyController::class, 'store'])
            ->name('property.store');
    });

    Route::delete('/customer/property/{id}', [PostPropertyController::class, 'destroy'])
        ->name('customer.property.delete');

    Route::get('/customer/property/{id}/edit', [PostPropertyController::class, 'edit'])->name('customer.property.edit');

    Route::put('/customer/property/{id}', [PostPropertyController::class, 'update'])->name('customer.property.update');

    Route::get('seller/property/{slug}', [PostPropertyController::class, 'show'])->name('customer.property.details');

    Route::get('/plans', [PlanController::class, 'index'])->name('plans.show');

    Route::post('/plans/buy/{id}', [PlanController::class, 'buy'])->name('plans.buy');
});


require __DIR__ . '/auth.php';
