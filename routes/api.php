<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\BlogController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\CartController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', [HomeController::class, 'test']);



//member
Route::post('/login',[MemberController::class, 'login']);
Route::post('/register',[MemberController::class, 'register']);

//cart
Route::get('/cart',[CartController::class,'index']);
Route::post('/cart/update',[CartController::class,'update']);
Route::post('/cart/add',[CartController::class,'add_to_cart']);

Route::middleware(['auth:sanctum'])->group(function () {
    //blog

    // Lấy danh sách bài viết (phân trang)
    Route::get('/blogs', [BlogController::class, 'list']);

    // Lấy chi tiết bài viết theo id
    Route::get('/blogs/{id}', [BlogController::class, 'show']);

    // Đánh giá bài viết 
    Route::post('/blogs/rate', [BlogController::class, 'rate']);

    // Gửi bình luận 
    Route::post('/blogs/{id}/comment', [BlogController::class, 'get_comment']);
});