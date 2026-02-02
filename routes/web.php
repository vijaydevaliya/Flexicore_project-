<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\SubcategoryController;
use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\ThemeSettingController;
use App\Http\Controllers\Admin\ProductRecommendationController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\ServicesController;



use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\OrderController;



// use App\Http\Controllers\Auth\VerificationController;


use App\Http\Controllers\MyAuth\LoginController;
use App\Http\Controllers\MyAuth\RegisterController;
use App\Http\Controllers\MyAuth\ForgotPasswordController;
use App\Http\Controllers\MyAuth\VerificationController;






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
//     return view('welcome');
// });

Route::middleware(['unauth'])->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'index')->name('login');
        Route::post('/login', 'login');
    });


    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'showRegistrationForm');
        Route::post('/register', 'register');
    });

    Route::controller(VerificationController::class)->group(function () {
        Route::get('/verify-email/{id}/{token}', 'verifyEmail');
        Route::post('/resend-verification-email', 'resendVerificationEmail');
    });


    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('forgot-password', 'showForgotPasswordForm');
        Route::post('send-otp', 'sendOtp');
        Route::get('verify-otp', 'showVerifyOtpForm');
        Route::post('verify-otp', 'verifyOtp');
        Route::get('reset-password', 'showResetPasswordForm');
        Route::post('reset-password', 'resetPassword');
    });
});

Route::controller(FrontendController::class)->group(function () {
    Route::get('/home', 'index')->name('home')->middleware('admin_only_redirect');
    Route::get('/', 'index')->name('home')->middleware('admin_only_redirect');
    Route::get('thank-you', 'thankyou')->middleware('admin_only_redirect')->middleware('admin_only_redirect');
    Route::get('/new-arrivals', 'newArrival')->middleware('admin_only_redirect');
    Route::get('/featured-products', 'featuredProducts')->middleware('admin_only_redirect');
    Route::get('search', 'searchProducts')->middleware('admin_only_redirect');
    Route::get('/search/suggestions', 'getSearchSuggestions')->middleware('admin_only_redirect');
    Route::get('/about-us', 'aboutUs')->middleware('admin_only_redirect')->name('about');
    Route::get('/contact-us', 'contactUs')->middleware('admin_only_redirect')->name('contact');
    Route::get('/collection/product', 'AllProducts')->middleware('admin_only_redirect')->name('product');
    Route::get('/collection/{category_slug}', 'products')->middleware('admin_only_redirect');
    Route::get('/collection/{category_slug}/{subcategory_slug}/{product_slug}', 'productView')->middleware('admin_only_redirect');
    Route::get('/collection/{category_slug}/{subcategory_slug}', 'subcategoryProductShow')->middleware('admin_only_redirect');
    Route::get('/inquiry', 'details')->middleware('admin_only_redirect')->name('inquiry');
});

Route::controller(App\Http\Controllers\Frontend\ContactController::class)->group(function () {
    Route::post('/contact', 'contactStore')->middleware('admin_only_redirect');
    Route::post('/inq2', 'InquiryStore')->middleware('admin_only_redirect');
});

Route::controller(App\Http\Controllers\Frontend\BlogController::class)->group(function () {
    Route::get('/blogs', 'index')->middleware('admin_only_redirect')->name('blog-details');
    Route::get('/blog/show/{slug}', 'show')->middleware('admin_only_redirect');
    Route::get('/blog/filter', 'filter')->name('blog.filter');
});

Route::controller(App\Http\Controllers\Frontend\ReviewController::class)->group(function () {
    Route::get('/reviews/{orderItemId}', 'create')->middleware('admin_only_redirect');
    Route::post('/reviews/{orderItemId}', 'store')->middleware('admin_only_redirect');
});


Route::controller(LoginController::class)->middleware(['auth', 'verified'])->group(function () {
    Route::get('/logout', 'logout');
});


Route::middleware(['auth', 'admin_only_redirect', 'verified'])->group(function () {

    Route::controller(WishlistController::class)->group(function () {
        Route::get('/wishlist', 'index');
    });

    Route::controller(CartController::class)->group(function () {
        Route::get('/cart', 'index');
    });

    Route::controller(CheckoutController::class)->group(function () {
        Route::get('/checkout', 'index');
        Route::get('/payment/{order_id}', 'paymentPage')->name('payment.page');
        Route::post('/payment/verify', 'verifyPayment')->name('payment.verify');
    });

    Route::controller(OrderController::class)->group(function () {
        Route::get('/orders', 'index');
        Route::get('/orders/{orderId}', 'show');
        Route::post('/orders/cancel/{orderId}', 'cancelOrder');
    });

    Route::controller(App\Http\Controllers\Frontend\UserController::class)->group(function () {
        Route::get('/profile', 'index');
        Route::get('/ edit-profile', 'edit');
        Route::post('/profile', 'updateUserDetails');
        Route::get('/change-password', 'passwordCreate');
        Route::post('/change-password', 'changePassword');
    });
});


Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {



    Route::controller(DashboardController::class)->group(function () {
        Route::get('dashboard', 'index');
        Route::get('profile', 'profileShow');
        Route::get('/edit-profile', 'edit');
        Route::post('/profile', 'updateUserDetails');
        Route::get('/change-password', 'passwordCreate');
        Route::post('/change-password', 'changePassword');
    });


    Route::controller(BlogController::class)->group(function () {
        Route::get('blogcategories', 'manageCategory');
        Route::get('blogcategory/createblogcategory', 'createCategory');
        Route::post('blogcategory/store', 'storeCategory');
        Route::get('blogcategory/edit/{id}', 'editCategory');
        Route::put('blogcategory/update/{id}', 'updateCategory');
        Route::delete('blogcategory/delete/{id}', 'deleteCategory');

        Route::get('blog/posts', 'index');
        Route::get('blog/post/createpost', 'create');
        Route::post('blog/post/store', 'store');
        Route::get('blog/post/editpost/{id}', 'edit');
        Route::put('blog/post/update/{id}', 'update');
        Route::delete('blog/post/deletepost/{id}', 'destroy');
    });

    Route::controller(AboutPageController::class)->group(function () {
        Route::get('about', 'index');
        Route::get('about/createSection', 'create');
        Route::post('about/store', 'store');
        Route::get('about/edit/{section}', 'edit');
        Route::put('about/update/{section}', 'update');
        Route::post('about/destroy/{section}', 'destroy');
    });


    Route::controller(SettingController::class)->group(function () {
        Route::get('site-settings', 'index');
        Route::post('site-settings', 'store');
    });

    Route::controller(ProductRecommendationController::class)->group(function () {
        Route::get('recommendations', 'index');
        Route::get('recommendationCreate', 'create');
        Route::post('recommendations', 'store');
        Route::get('recommendationCreate', 'create');
        Route::get('recommendationEdit/{id}', 'edit');
        Route::put('recommendationEdit/{id}', 'update');
        Route::delete('recommendationDelete/{id}', 'destroy');
    });

    Route::controller(CouponController::class)->group(function () {
        Route::get('coupons', 'index');
        Route::get('couponCreate', 'create');
        Route::post('coupons', 'store');
        Route::get('couponEdit/{id}', 'edit');
        Route::put('couponUpdate/{id}', 'update');
        Route::delete('couponDelete/{id}', 'destroy');
        Route::patch('coupons/toggleStatus/{id}', 'toggleStatus');
    });

    Route::controller(LocationController::class)->group(function () {
        Route::get('location', 'index');
        Route::post('location/update', 'update');
    });

    Route::controller(ThemeSettingController::class)->group(function () {
        Route::get('/theme-settings', 'index');
        Route::post('theme-settings/update', 'update');
    });

    Route::controller(ContactController::class)->group(function () {
        Route::get('contacts', [ContactController::class, 'index']);


        Route::get('contacts/{id}/reply', [ContactController::class, 'reply']);
        Route::post('contacts/{id}/reply', [ContactController::class, 'storeReply']);
        Route::delete('contacts/{id}', [ContactController::class, 'destroy']);

        // inquiry
        Route::get('inquiry',[ContactController::class,'index2']);
        Route::get('inquiry/{id}/reply2',[ContactController::class,'reply2']);

        Route::delete('inquiry/{id}',[ContactController::class,'destroy2']);

    });
    

    Route::controller(App\Http\Controllers\Admin\OrderController::class)->group(function () {
        Route::get('/orders', 'index');
        Route::get('/orders/{orderId}', 'show');
        Route::put('/orders/{orderld}', 'updateOrderStatus');


        Route::get('/invoice/{orderId}', 'viewInvoice');
        Route::get('/invoice/{orderId}/generate', 'generateInvoice');
        Route::get('/invoice/{orderId}/mail', 'mailInvoice');

        Route::post('/orders/refund/{orderId}', 'processRefund');
    });

    Route::controller(CategoryController::class)->group(function () {

        Route::get('/category/index', 'index');
        Route::get('/category/createCategory', 'create');
        Route::post('/category', 'store');
        Route::get('/category/{category}/edit', 'edit');
        Route::put('/category/{category}/', 'update');
    });

    Route::get('/brands', App\Livewire\Admin\Brand\Index::class);

    Route::get('/reviews', \App\Livewire\Admin\ReviewManagement::class);

    Route::controller(ProductController::class)->group(function () {
        Route::get('/products/show', 'index');
        Route::get('/products/createProduct', 'create');
        Route::get('/products/get-subcategories', 'getSubcategoriesByCategory');
        Route::post('/products', 'store');
        Route::get('/products/{id}/edit', 'edit');
        Route::get('/products/fetch-subcategories/{category_id}', 'fetchSubcategories');
        Route::get('/products/get-brands', action: 'getBrands');
        Route::get('/products/fetch-brands/{subcategory_id}', 'fetchBrands');
        Route::put('/products/{product}', 'update');

        Route::get('/product-image/{product_image_id}/delete', 'destroyImage');
        Route::get('/products/{product_id}/delete', 'destroy');

        Route::post('/product-color/{prod_color_id}', 'updateProductColorQty');

        Route::get('/product-color/{prod_color_id}/delete', 'deleteProductColor');
    });



    Route::controller(ColorController::class)->group(function () {
        Route::get('/colors', 'index');
        Route::get('/colors/createColor', 'create');
        Route::post('/colors/create', 'store');

        Route::get('/colors/{color}/edit', 'edit');
        Route::put('/colors/{color_id}/', 'update');

        Route::get('/colors/{color_id}/delete', 'destroy');
    });
    Route::controller(SliderController::class)->group(function () {
        Route::get('/sliders', 'index');
        Route::get('/sliders/createSlider', 'create');
        Route::post('/sliders/create', 'store');


        Route::get('/sliders/{slider}/edit', 'edit');
        Route::put('/sliders/{slider}', 'update');

        Route::get('/sliders/{slider}/delete', 'destory');
    });

    Route::controller(UserController::class)->group(function () {
        Route::get('/users/Show', 'index');
        Route::get('/users/createUser', 'create');
        Route::post('/users', 'store');
        Route::get('/users/{user_id}/edit', 'edit');
        Route::put('/users/{user_id}', 'update');
        Route::get('/users/{user_id}/delete', 'destroy');
    });
    Route::controller(SubcategoryController::class)->group(function () {
        Route::get('/subCategory/Index', 'index');
        Route::get('/subCategory/createSubcategory', 'create');
        Route::post('/subCategory', 'store');
        Route::get('/subCategory/{subcategory}/edit', 'edit');
        Route::put('/subCategory/{subcategory}/', 'update');
    });
});
