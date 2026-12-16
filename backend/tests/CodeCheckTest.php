<?php

declare(strict_types=1);

use App\EquipmentInventory\Domain\CodeCheck;
use PHPUnit\Framework\TestCase;

final class CodeCheckTest extends TestCase
{
    public function test_preserves_leading_zeros_and_input_order(): void
    {
        $result = CodeCheck::compare(['002', '2', '001'], ['001', '002']);

        self::assertSame(['002', '001'], $result->found);
        self::assertSame(['2'], $result->missing);
    }
}
