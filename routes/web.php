<?php

use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AgentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\MoneyController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Website\IndexController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('partials/layout');
// });

Route::controller(AuthController::class)->group(function () {
    Route::get('/admin/login', 'login')->name('login');
    Route::post('admin/login', 'postLogin')->name('postLogin');


});

Route::name('admin.')
    ->prefix('admin')
    ->middleware(['auth', 'adminCheck'])
    ->group(function () {

        Route::controller(AuthController::class)->group(function () {
            Route::get('/dashboard', 'dashboard')->name('admin.dashboard');
        });

        // Admin Profile
        Route::controller(AdminController::class)->group(function () {
            Route::get('/profile', 'profile')->name('admin.profile');
            Route::post('/profile', 'updateProfile')->name('admin.updateProfile');
            Route::post('/change-password', 'changePassword')->name('admin.changePassword');
            Route::post('/logout', 'logout')->name('admin.logout');
        });

        // CMS
    
        Route::controller(PageController::class)->group(function () {
            Route::get('/page', 'page')->name('admin.page');
            Route::get('/create-page', 'createPage')->name('admin.createPage');
            Route::post('/page', 'postPage')->name('admin.postPage');
            Route::get('/edit/page/{id}', 'editPage')->name('admin.editPage');
            Route::post('/update-page', 'updatePage')->name('admin.updatePage');
            Route::get('/page/status/update/{status}/{id}', 'pageStatusUpdate')->name('admin.pageStatusUpdate');

            // services
            Route::get('/services', 'services')->name('services');
            Route::get('/create-services', 'CreateServices')->name('CreateServices');
            Route::get('/edit-service/{id}', 'editService')->name('editService');
            Route::post('/update-service', 'updateService')->name('updateService');
            Route::post('/create-services', 'postServices')->name('postServices');
            Route::post('/delete-services', 'deleteServices')->name('deleteServices');

            Route::get('/testimonials', 'testimonials')->name('testimonials');
            Route::get('/testimonials-create', 'testimonialsCreate')->name('testimonials.create');
            Route::post('/testimonials-create', 'postTestimonialsCreate')->name('postTestimonialsCreate');
            Route::post('/testimonials-delete', 'deleteTestimonials')->name('testimonials.delete');
            Route::get('/edit-testimonials/{id}', 'editTestimonials')->name('editTestimonials');
            Route::post('/update-testimonials', 'updateTestimonials')->name('updateTestimonials');
        });

        // Users
        Route::controller(UserController::class)->group(function () {
            Route::get('/contact', 'contact')->name('admin.contact');
            Route::post('/contact/reply', 'replyContact')->name('contact.reply');
            Route::get('/contact/invoice/{id}', 'createInvoice')->name('contact.createInvoice');
            Route::post('/contact/send-invoice', 'sendInvoice')->name('contact.sendInvoice');
            Route::post('/contact/preview-invoice', 'previewInvoice')->name('contact.previewInvoice');
            Route::post('/contact/download-invoice', 'downloadInvoice')->name('contact.downloadInvoice');
            Route::post('/contact-delete', 'contactDelete')->name('contact.contactDelete');
            Route::get('/user', 'user')->name('admin.user');
            Route::get('/user/status/update/{status}/{id}', 'userStatusUpdate')->name('admin.userStatusUpdate');
            Route::get('/user/view/{id}', 'userView')->name('admin.userView');
            Route::post('/inactive', 'inactive')->name('inactive');

            Route::get('/vendor', 'vendor')->name('admin.vendor');
            Route::get('/vendor/status/update/{status}/{id}', 'vendorStatusUpdate')->name('admin.vendorStatusUpdate');
            Route::get('/vendor/view/{id}', 'vendorView')->name('admin.vendorView');
        });

        // Product
        Route::controller(ProductController::class)->group(function () {
            Route::get('/product', 'product')->name('admin.product');
            Route::get('/create-product', 'createProduct')->name('admin.createProduct');
            Route::post('/product', 'postProduct')->name('admin.postProduct');
            Route::get('/edit/product/{id}', 'editProduct')->name('admin.editProduct');
            Route::get('/product/view/{id}', 'productView')->name('admin.productView');
            Route::post('/update/product', 'updateProduct')->name('admin.updateProduct');
            Route::post('/product-delete', 'deleteProduct')->name('admin.deleteProduct');
            Route::post('/product-image-delete', 'deleteProductImage')->name('admin.deleteProductImage');
            Route::get('/product/status/update/{status}/{id}', 'productStatusUpdate')->name('admin.productStatusUpdate');
        });

    });


Route::get('/clear-everything', function () {

    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');   // Optional
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    return "🔥 All Laravel caches cleared successfully!";
});



//website
Route::get('/', [IndexController::class, 'index'])->name('index');
Route::get('/about', [IndexController::class, 'about'])->name('about');
Route::get('/contact-us', [IndexController::class, 'contactUs'])->name('contactUs');
Route::post('/contact-us', [IndexController::class, 'contactUsStore'])->name('contactUsStore');
Route::get('/architectural-advisory', [IndexController::class, 'advisorySupport'])->name('advisorySupport');
Route::get('/designing-services', [IndexController::class, 'designingServices'])->name('designingServices');
Route::get('/gallery', [IndexController::class, 'gallery'])->name('gallery');
Route::get('/lifestyle-services', [IndexController::class, 'lifestyleServices'])->name('lifestyleServices');
Route::get('/privacy-policy', [IndexController::class, 'privacyPolicy'])->name('privacyPolicy');
Route::get('/property-development', [IndexController::class, 'propertyDevelopment'])->name('propertyDevelopment');
Route::get('/terms-conditions', [IndexController::class, 'termConditions'])->name('termConditions');
Route::get('/property-acquisition', [IndexController::class, 'propertyAcquisition'])->name('propertyAcquisition');
// Route::get('/service-details/{type}', [IndexController::class, 'serviceDetails'])->name('serviceDetails');
Route::get('/property-development-carpentry-works', [IndexController::class, 'carpenterServices'])->name('carpenterServices');
Route::get('/property-development-landscape-works', [IndexController::class, 'landscapeServices'])->name('landscapeServices');
Route::get('/clear-page', [IndexController::class, 'clearPage'])->name('clearPage');
Route::get('/clear-log', [IndexController::class, 'clearLog']);

// Route::post('/newsletter-submit', function (Request $request) {
//     // You can store the email in database if needed
//     // Newsletter::create(['email' => $request->email]);

//     return back()->with('message', 'We will contact you soon');
// })->name('newsletter.submit');
Route::post('/newsletter-submit', [IndexController::class, 'newsletterSubmit'])
    ->name('newsletter.submit');

Route::get('/{slug}', [IndexController::class, 'serviceDetails'])
    ->name('serviceDetails');