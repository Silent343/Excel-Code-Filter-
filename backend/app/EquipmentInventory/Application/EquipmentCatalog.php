<?php

declare(strict_types=1);

namespace App\EquipmentInventory\Application;

use App\EquipmentInventory\Domain\Equipment;

interface EquipmentCatalog
{
    public function add(string $code, string $type, string $status, ?string $client, ?string $deliveryDate): int;

    /** @return list<Equipment> */
    public function all(): array;

    /**
     * @param list<string> $codes
     * @return list<string>
     */
    public function matchingInputs(array $codes, bool $partial): array;
}
