<?php

declare(strict_types=1);

use App\EquipmentInventory\Presentation\EquipmentController;
use Illuminate\Support\Facades\Route;

Route::get('equipos', [EquipmentController::class, 'index']);
Route::post('validar-equipos', [EquipmentController::class, 'check']);
Route::post('equipos', [EquipmentController::class, 'store']);
