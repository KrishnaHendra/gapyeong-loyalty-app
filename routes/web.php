<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\MemberController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [AuthController::class, 'index']);
Route::get('/login', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'loginHandler']);
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'registerHandler']);
Route::get('/logout', [AuthController::class, 'logoutHandler']);

// Administrator
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/dashboard', [AdminController::class, 'index']);
Route::get('/admin/user', [AdminController::class, 'user'])->name('admin.user');
Route::post('/admin/user', [AdminController::class, 'storeUser'])->name('admin.user.store');
Route::put('/admin/user/{user}', [AdminController::class, 'updateUser'])->name('admin.user.update');
Route::delete('/admin/user/{user}', [AdminController::class, 'destroyUser'])->name('admin.user.destroy');
Route::get('/admin/promo', [AdminController::class, 'promo'])->name('admin.promo');
Route::post('/admin/promo', [AdminController::class, 'storePromo'])->name('admin.promo.store');
Route::put('/admin/promo/{promo}', [AdminController::class, 'updatePromo'])->name('admin.promo.update');
Route::delete('/admin/promo/{promo}', [AdminController::class, 'destroyPromo'])->name('admin.promo.destroy');
Route::post('/admin/promo/{promo}/main', [AdminController::class, 'setMainPromo'])->name('admin.promo.main');
Route::get('/admin/point', [AdminController::class, 'point'])->name('admin.point');
Route::post('/admin/point', [AdminController::class, 'updatePoint'])->name('admin.point.update');
Route::get('/admin/profile', [AdminController::class, 'profile'])->name('admin.profile');
Route::get('/admin/profile/edit', [AdminController::class, 'editProfile'])->name('admin.profile.edit');
Route::post('/admin/profile', [AdminController::class, 'updateProfile'])->name('admin.profile.update');

// Cashier
Route::get('/cashier', [CashierController::class, 'index']);
Route::get('/cashier/dashboard', [CashierController::class, 'index']);
Route::get('/cashier/scan', [CashierController::class, 'scan'])->name('cashier.scan');
Route::post('/cashier/scan/lookup', [CashierController::class, 'lookupMember'])->name('cashier.scan.lookup');
Route::post('/cashier/transactions', [CashierController::class, 'storeTransaction'])->name('cashier.transactions.store');
Route::get('/cashier/profile', [CashierController::class, 'profile'])->name('cashier.profile');
Route::get('/cashier/profile/edit', [CashierController::class, 'editProfile'])->name('cashier.profile.edit');;
Route::post('/cashier/profile', [CashierController::class, 'updateProfile'])->name('cashier.profile.update');;

// Member
Route::get('/member', [MemberController::class, 'index']);
Route::get('/member/dashboard', [MemberController::class, 'dashboard'])->name('member.dashboard');
Route::get('/member/promo', [MemberController::class, 'promo'])->name('member.promo');
Route::get('/member/barcode', [MemberController::class, 'barcode'])->name('member.barcode');
Route::get('/member/profile', [MemberController::class, 'profile'])->name('member.profile');
Route::get('/member/profile/edit', [MemberController::class, 'editProfile'])->name('member.profile.edit');
Route::post('/member/profile', [MemberController::class, 'updateProfile'])->name('member.profile.update');
