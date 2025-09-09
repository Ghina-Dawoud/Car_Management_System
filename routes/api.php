<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\RentController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AdditionalController;
use App\Http\Controllers\EmployeeController;
// use App\Http\Controllers\RentAdditionalController;
use App\Http\Controllers\RentAdditionalController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\NotificationController;
use App\Http\Middleware\EmployeeMiddleware;
use App\Http\Middleware\BlackListMiddleware;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::group(['prefix' => 'auth'], function () {

    Route::post('/create_profile',[UserController::class,'create_profile']);

    Route::post('/update_profile',[UserController::class,'update_profile'])->middleware('auth:sanctum');

    Route::get('/profile',[UserController::class,'view_profile'])->middleware('auth:sanctum');

    Route::post('/login',[UserController::class,'login']);

    Route::get('/logout',[UserController::class,'logout'])->middleware('auth:sanctum');

    Route::post('/change_password',[UserController::class,'change_password'])->middleware('auth:sanctum');


});

Route::group(['prefix' => 'user'], function () {

    Route::post('/rate', [UserController::class, 'rate'])->middleware('auth:sanctum');
    Route::get('/getRate', [UserController::class, 'getRate'])->middleware('auth:sanctum');
    Route::get('/cars', [UserController::class, 'getUserCars'])->middleware('auth:sanctum');
    Route::post('/reminder', [UserController::class, 'addReminder'])->middleware('auth:sanctum');
    Route::get('/get_all', [UserController::class, 'index']);

    Route::post('/{id}', [UserController::class, 'update']);
    Route::delete('/{id}', [UserController::class, 'delete']);
    
    Route::get('/filter/{type}', [UserController::class, 'User_filtering']);

});
Route::post('create/user', [UserController::class, 'create']);

Route::group(['prefix' => 'car'], function () {
    
    Route::get('/all_cars',[CarController::class,'all_cars']); // mobile app

    Route::get('/all',[CarController::class,'get_all_cars']);//->middleware(BlackListMiddleware::class); // dashboard
    
    Route::get('/rented',[CarController::class,'rented_cars']);
    
    Route::delete('/delete/{id}', [CarController::class, 'destroy']);
    
    // Route::post('/Create',[CarController::class,'store1']);

    // Route::post('/update_profile',[CarController::class,'update_profile']);

    // Route::get('/profile',[CarController::class,'view_profile']);

    Route::get('/filter', [CarController::class, 'filter']); //->middleware('auth:sanctum'); // mobile app
    Route::get('/filter_cars', [CarController::class, 'filter_cars']); //->middleware('auth:sanctum'); // dashboard

    Route::get('/filter/info', [CarController::class, 'getFilterInfo']);//->middleware('auth:sanctum');

    // Route::post('/store', [CarController::class, 'store']); //->middleware('auth:sanctum');

    Route::post('/store', [CarController::class, 'store']); //->middleware('auth:sanctum');
    Route::post('/update/{id}', [CarController::class, 'update']); //->middleware('auth:sanctum');

});

Route::group(['prefix' => 'company'], function () {
    Route::get('/info',[CompanyController::class,'getCompanyInfo']);//->middleware('auth:sanctum');
    Route::post('/update',[CompanyController::class,'update']);//->middleware('auth:sanctum');
    Route::get('/rate',[CompanyController::class,'getCompanyRate']);//->middleware('auth:sanctum');
    Route::get('/calculated_info',[CompanyController::class,'getCalculatedInfo']);//->middleware('auth:sanctum');
});

Route::group(['prefix' => 'rent'], function () {
    Route::post('/create', [RentController::class, 'create'])->middleware('auth:sanctum');
    Route::get('/getall', [RentController::class, 'index'])->middleware(EmployeeMiddleware::class);
    Route::get('/getall', [RentController::class, 'index'])->middleware(EmployeeMiddleware::class);
    Route::post('response/{id}', [RentController::class, 'update'])->middleware(['auth:sanctum',EmployeeMiddleware::class]);
    Route::post('/confirm_payment/{id}', [RentController::class, 'confirm_payment']);//->middleware(['auth:sanctum',EmployeeMiddleware::class]);
    
});


Route::group(['prefix' => 'reservation'], function () {
    Route::post('/create', [ReservationController::class, 'create'])->middleware('auth:sanctum');
    Route::get('/getall', [ReservationController::class, 'index'])->middleware(EmployeeMiddleware::class);
    Route::post('/', [ReservationController::class, 'index'])->middleware(EmployeeMiddleware::class);
    Route::get('/scheduler', [ReservationController::class, 'Scheduler']);
    Route::post('response/{id}', [ReservationController::class, 'update'])->middleware(['auth:sanctum',EmployeeMiddleware::class]);
 
});

Route::group(['prefix' => 'additional'], function () {
    Route::get('/get', [AdditionalController::class, 'index']);//->middleware('auth:sanctum');
});

Route::post('/send-notification', [NotificationController::class, 'send']);


            //////////Employee///////////
Route::group(['prefix' => 'employee'], function () {
    Route::post('/login', [EmployeeController::class, 'login_employee']);
    Route::get('/{type}', [EmployeeController::class, 'employee_filtering'])->middleware(EmployeeMiddleware::class);
    Route::get('/{type} ', [EmployeeController::class, 'employee_filtering '])->middleware(EmployeeMiddleware::class);
    Route::post('create', [EmployeeController::class, 'create_employee'])->middleware(['auth:sanctum',EmployeeMiddleware::class]);
    Route::post('updete/{id}', [EmployeeController::class, 'update'])->middleware(['auth:sanctum',EmployeeMiddleware::class]);
    Route::delete('delete/{id}', [EmployeeController::class, 'delete'])->middleware(['auth:sanctum',EmployeeMiddleware::class]);
    Route::get('/logout',[EmployeeController::class,'logout'])->middleware(['auth:sanctum',EmployeeMiddleware::class]);
}); 

//Route::get('/gg', [EmployeeController::class, 'index ']);//->middleware('auth:sanctum','abilities:employee');
Route::get('all/employees', [EmployeeController::class, 'index'])->middleware(EmployeeMiddleware::class);;


Route::group(['prefix' => 'additional'], function () {
    Route::get('/get', [AdditionalController::class, 'index']); //->middleware('auth:sanctum');
});

Route::group(['prefix' => 'contract'], function () {
    Route::get('/all', [ContractController::class, 'get_contracts']); //->middleware('auth:sanctum');
    Route::post('/close/{id}', [ContractController::class, 'close_contract']); //->middleware('auth:sanctum');
    Route::post('/create', [ContractController::class, 'create'])->middleware(['auth:sanctum',EmployeeMiddleware::class]);
    Route::get('/state/{state}', [ContractController::class, 'get_contracts_by_state']); //->middleware('auth:sanctum');
});
Route::get('/rent', [RentAdditionalController::class, 'pp']);

Route::get('/notification/get_all', [NotificationController::class, 'getNotification']);