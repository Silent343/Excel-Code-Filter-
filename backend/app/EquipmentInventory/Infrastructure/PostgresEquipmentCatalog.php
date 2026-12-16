<?php

declare(strict_types=1);

namespace App\EquipmentInventory\Infrastructure;

use App\EquipmentInventory\Application\EquipmentCatalog;
use App\EquipmentInventory\Domain\Equipment;
use Illuminate\Support\Facades\DB;

final class PostgresEquipmentCatalog implements EquipmentCatalog
{
    public function add(string $code, string $type, string $status, ?string $client, ?string $deliveryDate): int
    {
        return DB::table('equipos')->insertGetId([
            'codigo' => $code,
            'tipo' => $type,
            'estado' => $status,
            'cliente' => $client,
            'fecha_entrega' => $deliveryDate,
        ]);
    }

    public function all(): array
    {
        return DB::table('equipos')->orderBy('id')->get()
            ->map(static fn (object $row) => new Equipment(
                $row->id, $row->codigo, $row->tipo, $row->cliente, $row->estado, $row->fecha_entrega,
            ))->all();
    }

    public function matchingInputs(array $codes, bool $partial): array
    {
        if ($partial) {
            $rows = DB::select(<<<'SQL'
                SELECT value AS input
                FROM jsonb_array_elements_text(?::jsonb)
                WHERE EXISTS (
                    SELECT 1 FROM equipos
                    WHERE strpos(lower(codigo), lower(value)) > 0
                )
                SQL, [json_encode($codes, JSON_THROW_ON_ERROR)]);

            return array_column($rows, 'input');
        }

        return DB::table('equipos')->whereIn('codigo', $codes)->pluck('codigo')->all();
    }
}
