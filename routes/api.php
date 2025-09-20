
<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RideController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/rides/request', [RideController::class, 'requestRide']);
    Route::post('/rides/{ride}/accept', [RideController::class, 'acceptRide']);
    Route::post('/rides/{ride}/complete', [RideController::class, 'completeRide']);

    Route::post('/payments/{ride}', [PaymentController::class, 'store']);
    Route::post('/reviews/{ride}', [ReviewController::class, 'store']);
});
?>