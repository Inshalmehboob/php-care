<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\php_care;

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
     return view('welcome');
 });
Route::get('/abc', function () {
    return view('doctor');
});

 
Route::get('about',[php_care::class,'about']);
Route::get('service',[php_care::class,'service']);
Route::get('price',[php_care::class,'price']);
Route::get('blog',[php_care::class,'blog']);
Route::get('detail',[php_care::class,'detail']);
Route::get('team',[php_care::class,'team']);
Route::get('testimonial',[php_care::class,'testimonial']);
Route::get('appointment',[php_care::class,'appointment']);
Route::get('search',[php_care::class,'search']);
Route::get('contact',[php_care::class,'contact']);
Route::get('login',[php_care::class,'login']);
Route::get('register',[php_care::class,'register']);
Route::get('admin',[php_care::class,'admin']); 
Route::get('adminfetch',[php_care::class,'adminfetch']); 

Route::post('contact',[php_care::class,'create']);
Route::post('bookappointment',[php_care::class,'create2nd']);

Route::post('SignUp' ,[php_care::class, 'SignUp_logic'])->name("SignUp");
Route::post('SignIn' ,[php_care::class, 'SignIn_logic'])->name("Signin");

// isko flhl hath ni lagana
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
