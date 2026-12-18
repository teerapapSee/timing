<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/










// font end
Route::get('/', 'HomeController@index')->name('index');
Route::get('/index', 'HomeController@index')->name('index');
Route::get('/temple', 'TempleController@index')->name('temple');
Route::get('/contact', 'ContactController@index')->name('contact');


// back end
Route::get('/admin', 'AdminController@index')->name('admin_login');
Route::get('/admin/dashboard', 'AdminController@dashboard')->name('admin_dashboard');
Route::get('/admin/home/logo', 'AdminEditHomeController@pageEditLogoHomePage')->name('pageEditLogoHomePage');
Route::post('/admin/home/logo/update', 'AdminEditHomeController@updateLogoHomePage')->name('updateLogoHomePage');
Route::get('/admin/home/detail', 'AdminEditHomeController@pageEditDetailHomePage')->name('pageEditDetailHomePage');
Route::post('/admin/home/detail/update', 'AdminEditHomeController@updateDetailHomePage')->name('updateDetailHomePage');
Route::get('/admin/home/slide1', 'AdminEditHomeController@pageEditHomePageSlide1')->name('pageEditHomePageSlide1');
Route::post('/admin/home/slide1/update', 'AdminEditHomeController@updateHomePageSlide1')->name('updateHomePageSlide1');
Route::get('/admin/home/paraghap2', 'AdminEditHomeController@pageEditHomePageParaghap2')->name('pageEditHomePageParaghap2');
Route::post('/admin/home/paraghap2/update', 'AdminEditHomeController@updateHomePageParaghap2')->name('updateHomePageParaghap2');
Route::get('/admin/home/paraghap3', 'AdminEditHomeController@pageEditHomePageParaghap3')->name('pageEditHomePageParaghap3');
Route::post('/admin/home/paraghap3/update', 'AdminEditHomeController@updateHomePageParaghap3')->name('updateHomePageParaghap3');


Route::get('/admin/temple/cover', 'AdminEditTempleController@pageEditTempleCoverPage')->name('pageEditTempleCoverPage');
Route::post('/admin/temple/cover/update', 'AdminEditTempleController@updateTempleCoverPage')->name('updateTempleCoverPage');
Route::get('/admin/temple/paraghap1', 'AdminEditTempleController@pageEditTempleParaghap1Page')->name('pageEditTempleParaghap1Page');
Route::post('/admin/temple/paraghap1/update', 'AdminEditTempleController@updateTempleParaghap1Page')->name('updateTempleParaghap1Page');
Route::get('/admin/temple/paraghap2', 'AdminEditTempleController@pageEditTempleParaghap2Page')->name('pageEditTempleParaghap2Page');
Route::post('/admin/temple/paraghap2/update', 'AdminEditTempleController@updateTempleParaghap2Page')->name('updateTempleParaghap2Page');
Route::get('/admin/temple/paraghap3', 'AdminEditTempleController@pageEditTempleParaghap3Page')->name('pageEditTempleParaghap3Page');
Route::post('/admin/temple/paraghap3/update', 'AdminEditTempleController@updateTempleParaghap3Page')->name('updateTempleParaghap3Page');
Route::post('/admin/temple/paraghap3/delete', 'AdminEditTempleController@deleteTempleParaghap3Page')->name('deleteTempleParaghap3Page');

require __DIR__.'/auth.php';
