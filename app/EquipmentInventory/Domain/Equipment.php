<?php

declare(strict_types=1);

namespace App\EquipmentInventory\Domain;

final readonly class Equipment
{
    public function __construct(
        public int $id,
        public string $code,
        public string $type,
        public ?string $client,
        public string $status,
        public ?string $deliveryDate,
    ) {}
}
