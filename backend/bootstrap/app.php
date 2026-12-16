<?php

declare(strict_types=1);

use App\EquipmentInventory\Application\EquipmentCatalog;
use App\EquipmentInventory\Infrastructure\PostgresEquipmentCatalog;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', api: __DIR__.'/../routes/api.php')
    ->withMiddleware(static function (Middleware $middleware): void {})
    ->withExceptions(static function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(static fn () => true);
    })
    ->create();

$app->bind(EquipmentCatalog::class, PostgresEquipmentCatalog::class);

return $app;
