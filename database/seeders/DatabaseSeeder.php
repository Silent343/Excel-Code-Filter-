<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('equipos')->insertOrIgnore([
            [
                'codigo' => 'EQ001',
                'tipo' => 'Laptop',
                'cliente' => 'Example Corp',
                'estado' => 'Rented',
                'fecha_entrega' => '2026-01-15',
            ],
            [
                'codigo' => 'EQ002',
                'tipo' => 'Monitor',
                'cliente' => null,
                'estado' => 'Available',
                'fecha_entrega' => null,
            ],
        ]);
    }
}
