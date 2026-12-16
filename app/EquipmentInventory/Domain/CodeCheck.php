<?php

declare(strict_types=1);

namespace App\EquipmentInventory\Domain;

final readonly class CodeCheck
{
    private function __construct(public array $found, public array $missing) {}

    /** @param list<string> $requested
     *  @param list<string> $registered
     */
    public static function compare(array $requested, array $registered): self
    {
        $known = array_fill_keys($registered, true);
        $found = [];
        $missing = [];

        foreach ($requested as $code) {
            if (isset($known[$code])) {
                $found[] = $code;
            } else {
                $missing[] = $code;
            }
        }

        return new self($found, $missing);
    }
}
