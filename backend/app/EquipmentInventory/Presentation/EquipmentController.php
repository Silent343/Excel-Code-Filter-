<?php

declare(strict_types=1);

namespace App\EquipmentInventory\Presentation;

use App\EquipmentInventory\Application\CheckEquipmentCodes;
use App\EquipmentInventory\Application\EquipmentCatalog;
use App\EquipmentInventory\Domain\Equipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class EquipmentController
{
    public function index(EquipmentCatalog $catalog): JsonResponse
    {
        return response()->json(array_map(static fn (Equipment $item) => [
            'id' => $item->id,
            'codigo' => $item->code,
            'tipo' => $item->type,
            'cliente' => $item->client,
            'estado' => $item->status,
            'fecha_entrega' => $item->deliveryDate,
        ], $catalog->all()));
    }

    public function check(Request $request, CheckEquipmentCodes $check): JsonResponse
    {
        $input = $request->validate([
            'partial' => ['sometimes', 'boolean'],
            'codigos' => ['required', 'array', 'list', 'max:1000'],
            'codigos.*' => ['required', 'string', 'max:64', 'not_regex:/\x00/'],
        ]);

        $result = $check->execute($input['codigos'], (bool) ($input['partial'] ?? false));

        return response()->json([
            'encontrados' => $result->found,
            'no_encontrados' => $result->missing,
        ]);
    }
}
