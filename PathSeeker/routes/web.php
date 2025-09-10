<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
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

Route::get('/', function () {
    return view('index');
});

                    // Admin-Route
//--------------------------------------------------------------------------

    Route::view('admin-login','admin-dashboard.login');
    Route::post('admin-login', [AdminController::class, 'login']);

    Route::view('admin/forget-password','admin-dashboard.forget-password');
    Route::post('admin-forget-password', [AdminController::class, 'forget_password']);

    
    
   Route::middleware(['adminAuth'])->group(function () {
    Route::get('admin-dashboard', [AdminController::class, 'count']);
});
 
    


                    // Students-Route
//--------------------------------------------------------------------------

    Route::view('user-registration','user-portal.user-registration');
    Route::post('add-user', [StudentController::class, 'add_user']);

    Route::view('user-login','user-portal.user-login');
    Route::post('user-login', [StudentController::class, 'login']);

    Route::middleware(['userAuth'])->group(function () {
    Route::get('user-portal', [StudentController::class, 'protal']);

});

    Route::view('user-forget-password','user-portal.user-forget-password');
    Route::post('user-forget-password', [StudentController::class, 'forget']);


    Route::get('user-logout', [StudentController::class, 'logout']);


