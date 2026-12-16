<?php

declare(strict_types=1);

namespace App\EquipmentInventory\Application;

use App\EquipmentInventory\Domain\Equipment;

interface EquipmentCatalog
{
    /** @return list<Equipment> */
    public function all(): array;

    /**
     * @param list<string> $codes
     * @return list<string>
     */
    public function matchingInputs(array $codes, bool $partial): array;
}
