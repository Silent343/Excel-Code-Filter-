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
            ['codigo' => 'EQ003', 'tipo' => 'Tablet', 'cliente' => 'Andes Digital', 'estado' => 'Rented', 'fecha_entrega' => '2026-02-10'],
            ['codigo' => 'EQ004', 'tipo' => 'Laptop', 'cliente' => null, 'estado' => 'Maintenance', 'fecha_entrega' => null],
            ['codigo' => 'EQ005', 'tipo' => 'Monitor', 'cliente' => 'Nova Labs', 'estado' => 'Rented', 'fecha_entrega' => '2026-03-08'],
            ['codigo' => 'EQ006', 'tipo' => 'Laptop', 'cliente' => null, 'estado' => 'Available', 'fecha_entrega' => null],
            ['codigo' => 'EQ-A12', 'tipo' => 'Tablet', 'cliente' => 'Pacific Group', 'estado' => 'Rented', 'fecha_entrega' => '2026-04-20'],
            ['codigo' => 'LT-204', 'tipo' => 'Laptop', 'cliente' => null, 'estado' => 'Available', 'fecha_entrega' => null],
        ]);
    }
}
