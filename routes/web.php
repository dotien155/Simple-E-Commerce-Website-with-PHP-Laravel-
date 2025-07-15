<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Frontend\UserController as FrontendUserController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Frontend\BlogController as FrontendBlogController;
use App\Http\Controllers\Frontend\MemberController;
use App\Http\Controllers\Frontend\OnePageController;
use App\Http\Controllers\Frontend\FrontendHomeController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\MailController;


// Route::get('/',[UserController::class, 'index']);

Route::get('/', function () {
    return view('welcome');
});
//ADMIN
Route::group([
    'middleware' =>['admin']    
], function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/admin/profile', [AdminUserController::class, 'profile'])->name('profile');
    Route::post('/admin/profile', [AdminUserController::class, 'update'])->name('profile.update');


    //country
    Route::get('/admin/country',[CountryController::class,'list'])->name('country.list');
    Route::get('/admin/add_country',[CountryController::class,'add'])->name('country.add');
    Route::post('/admin/add_country',[CountryController::class,'insert'])->name('country.insert');
    Route::get('/admin/delete_country/{id}',[CountryController::class,'delete'])->name('country.delete');

    //admin/Blogs
    Route::get('/admin/blog',[AdminBlogController::class,'list'])->name('blog.list');
    Route::get('/admin/add_blog',[AdminBlogController::class,'add'])->name('blog.add');
    Route::post('/admin/add_blog',[AdminBlogController::class,'insert'])->name('blog.insert');
    Route::get('/admin/delete_blog/{id}',[AdminBlogController::class,'delete'])->name('blog.delete');

    //admin/category
    Route::get('/admin/category',[CategoryController::class,'list'])->name('category.list');
    Route::get('/admin/add_category',[CategoryController::class,'add'])->name('category.add');
    Route::post('/admin/add_category',[CategoryController::class,'insert'])->name('category.insert');
    Route::get('/admin/delete_category/{id}',[CategoryController::class,'delete'])->name('category.delete');

    //admin/brand
    Route::get('/admin/brand',[BrandController::class,'list'])->name('brand.list');
    Route::get('/admin/add_brand',[BrandController::class,'add'])->name('brand.add');
    Route::post('/admin/add_brand',[BrandController::class,'insert'])->name('brand.insert');
    Route::get('/admin/delete_brand/{id}',[BrandController::class,'delete'])->name('brand.delete');

});

//MEMBER
Route::group([
    'middleware' =>['member']
], function () {


//logout cho frontend
Route::post('/logout', [FrontendUserController::class, 'logout'])->name('logout');

//frontend/blog
Route::get('/frontend/blog',[FrontendBlogController::class,'list'])->name('frontend.blog.list');

//frontend/blog/blog_detail
Route::get('/frontend/blog_detail/{id}',[FrontendBlogController::class,'show'])->name('blog_detail.show');

//frontend/blog/blog_detail/rate
Route::post('/frontend/blog_detail',[FrontendBlogController::class,'rate'])->name('blog.rate');

//frontend/blog/blog_detail/rate
Route::post('/frontend/blog_detail/{id}',[FrontendBlogController::class,'get_comment'])->name('blog.get_comment');

//frontend/account/update
Route::get('frontend/account',[FrontendUserController::class,'account'])->name('account');
Route::post('frontend/account',[FrontendUserController::class,'update_account'])->name('account.update');

//frontend/product/add
Route::get('frontend/add-product',[ProductController::class,'add'])->name('product.add');
Route::post('frontend/add-product',[ProductController::class,'store'])->name('product.store');

//frontend/product/ my product
Route::get('frontend/my-product',[ProductController::class,'index'])->name('product.list');

//frontend/product/ detail product
Route::get('frontend/detail-product/{id}',[ProductController::class,'detail'])->name('product.detai;');

//frontend/product/ edit product
Route::get('frontend/edit-product/{id}',[ProductController::class,'edit'])->name('product.edit');
Route::post('frontend/edit-product/{id}',[ProductController::class,'update'])->name('product.update');

//frontend/cart
Route::get('frontend/cart',[CartController::class,'index'])->name('cart');
Route::post('frontend/cart',[CartController::class,'update'])->name('cart.update');

//frontend/checkout
Route::get('frontend/checkout',[CheckoutController::class,'index'])->name('checkout');
Route::post('frontend/sendCart', [CheckoutController::class, 'sendCart'])->name('checkout.sendCart');

});

//MEMBERISLOGIN
Route::group([
    'middleware' => ['memberislogin']
], function () {

//frontend/register
Route::get('/frontend/register', [MemberController::class, 'index'])->name('register');
Route::post('/frontend/register', [MemberController::class, 'create'])->name('register.create');

//frontend/login
Route::get('/frontend/login', [MemberController::class, 'index_login'])->name('index_login');
Route::post('/frontend/login', [MemberController::class, 'login'])->name('login_member');

//route mac dinh cua laravel ( dki, dnhap, quen mkhau)
Auth::routes();

});

//frontend/index
Route::get('/frontend/index',[FrontendHomeController::class,'index'])->name('index');
Route::post('/frontend/add-to-cart',[FrontendHomeController::class,'add_to_cart'])->name('index.add_to_cart');


//frontend/search-advanced
Route::get('frontend/search',[SearchController::class,'index'])->name('search.advanced');
Route::get('frontend/search_price',[SearchController::class,'searchPrice'])->name('search.price');




//mail
Route::get('/test',[MailController::class,'index'])->name('mail.test');


