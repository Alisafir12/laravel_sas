<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DeliveryController;

Route::get('/', function () {
    return redirect('/delivery');
});

Route::get('/delivery', [DeliveryController::class, 'index'])->name('delivery.index');
Route::get('/delivery/create', [DeliveryController::class, 'create'])->name('delivery.create');
Route::post('/delivery', [DeliveryController::class, 'store'])->name('delivery.store');
Route::get('/delivery/{delivery}', [DeliveryController::class, 'show'])->name('delivery.show');
Route::get('/api/truck-types', [DeliveryController::class, 'getTruckTypes'])->name('api.truck-types');
Route::get('/api/deliveries', [DeliveryController::class, 'apiDeliveries'])->name('api.deliveries');
Route::get('/deliveries', [DeliveryController::class, 'list'])->name('delivery.list');
