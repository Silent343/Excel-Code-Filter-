<?php

declare(strict_types=1);

namespace App\EquipmentInventory\Infrastructure;

use App\EquipmentInventory\Application\EquipmentCatalog;
use App\EquipmentInventory\Domain\Equipment;
use Illuminate\Support\Facades\DB;

final class PostgresEquipmentCatalog implements EquipmentCatalog
{
    public function all(): array
    {
        return DB::table('equipos')->orderBy('id')->get()
            ->map(static fn (object $row) => new Equipment(
                $row->id, $row->codigo, $row->tipo, $row->cliente, $row->estado, $row->fecha_entrega,
            ))->all();
    }

    public function registeredCodes(array $codes): array
    {
        return DB::table('equipos')->whereIn('codigo', $codes)->pluck('codigo')->all();
    }
}
