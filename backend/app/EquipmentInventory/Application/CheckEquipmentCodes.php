<?php

declare(strict_types=1);

namespace App\EquipmentInventory\Application;

use App\EquipmentInventory\Domain\CodeCheck;

final readonly class CheckEquipmentCodes
{
    public function __construct(private EquipmentCatalog $catalog) {}

    /** @param list<string> $codes */
    public function execute(array $codes, bool $partial = false): CodeCheck
    {
        $uniqueCodes = array_values(array_unique($codes));

        return CodeCheck::compare($uniqueCodes, $this->catalog->matchingInputs($uniqueCodes, $partial));
    }
}
