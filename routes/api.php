<?php

use App\Http\Controllers\AnimalProductionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvocadoCropController;
use App\Http\Controllers\CattleController;
use App\Http\Controllers\CoffeCropController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\HenController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\UserAppController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


/*
|--------------------------------------------------------------------------
| Rutas Protegidas (requieren token)
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // =========================
    // USER APPS
    // =========================
    Route::get('user_apps', [UserAppController::class,'index'])->name('api.v1.userapps.index');
    Route::post('user_apps', [UserAppController::class,'store'])->name('api.v1.userapps.store');
    Route::get('user_apps/{user_app}', [UserAppController::class,'show'])->name('api.v1.userapps.show');

    Route::post(
        '/user_apps/{id}/update-profile',
        [AuthController::class, 'updateProfile']
    );

    // =========================
    // RECOMMENDATIONS
    // =========================
    Route::get('recommendations', [RecommendationController::class,'index']);
    Route::post('recommendations', [RecommendationController::class,'store']);
    Route::get('recommendations/{recommendation}', [RecommendationController::class,'show']);

    // =========================
    // ANIMAL PRODUCTIONS
    // =========================
    Route::get('animal_productions', [AnimalProductionController::class,'index'])->name('api.v1.animal_production.index');
    Route::post('animal_productions', [AnimalProductionController::class,'store'])->name('api.v1.animal_production.store');
    Route::get('animal_productions/{animal_production}', [AnimalProductionController::class,'show'])->name('api.v1.animal_production.show');

    // =========================
    // HENS
    // =========================
    Route::get('hens', [HenController::class,'index'])->name('api.v1.hen.index');
    Route::post('hens', [HenController::class,'store'])->name('api.v1.hen.store');
    Route::get('hens/{hen}', [HenController::class,'show'])->name('api.v1.hen.show');

    // =========================
    // CATTLES
    // =========================
    Route::get('cattles', [CattleController::class,'index'])->name('api.v1.cattle.index');
    Route::post('cattles', [CattleController::class,'store'])->name('api.v1.cattle.store');
    Route::get('cattles/{cattle}', [CattleController::class,'show'])->name('api.v1.cattle.show');

    // =========================
    // CROPS
    // =========================
    Route::get('crops', [CropController::class,'index'])->name('api.v1.crops.index');
    Route::post('crops', [CropController::class,'store'])->name('api.v1.crops.store');
    Route::get('crops/{crop}', [CropController::class,'show'])->name('api.v1.crops.show');

    // =========================
    // COFFE CROPS
    // =========================
    Route::get('coffe_crops', [CoffeCropController::class,'index'])->name('api.v1.coffe_crops.index');
    Route::post('coffe_crops', [CoffeCropController::class,'store'])->name('api.v1.coffe_crops.store');
    Route::get('coffe_crops/{coffe_crop}', [CoffeCropController::class,'show'])->name('api.v1.coffe_crops.show');

    // =========================
    // AVOCADO CROPS
    // =========================
    Route::get('avocado_crops', [AvocadoCropController::class,'index'])->name('api.v1.avocado_crops.index');
    Route::post('avocado_crops', [AvocadoCropController::class,'store'])->name('api.v1.avocado_crops.store');
    Route::get('avocado_crops/{avocado_crop}', [AvocadoCropController::class,'show'])->name('api.v1.avocado_crops.show');

    // =========================
    // FINANCES
    // =========================
    Route::prefix('finances')->group(function () {
        
        Route::get('/', [FinanceController::class, 'index']);
        Route::post('/', [FinanceController::class, 'store']);
        Route::get('/{id}', [FinanceController::class, 'show']);
        Route::put('/{id}', [FinanceController::class, 'update']);
        Route::delete('/{id}', [FinanceController::class, 'destroy']);

        Route::get('/statistics/summary', [FinanceController::class, 'statistics']);
        Route::patch('/{id}/pay-installment', [FinanceController::class, 'payDebtInstallment']);
        Route::post('/ajax', [FinanceController::class, 'storeAjax']);
    });

});


/*
|--------------------------------------------------------------------------
| Rutas SOLO ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    // Route::get('/admin/users', function () {
    //     return \App\Models\UserApp::all();
    // });

    Route::get('/admin/users', [UserAppController::class, 'index']);

});
Route::get('/admin/users/search', [UserAppController::class, 'search']);
Route::delete('/admin/users/{id}', [UserAppController::class, 'destroy']);

use App\Models\UserApp;

Route::get('/users', function () {
    return response()->json(UserApp::all());
});