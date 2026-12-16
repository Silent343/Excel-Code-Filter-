<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/docs', fn () => response()->file(resource_path('docs.html')));
Route::get('/openapi.json', fn () => response()->file(resource_path('openapi.json')));
