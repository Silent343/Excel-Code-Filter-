<?php

declare(strict_types=1);

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\DB;

final class EquipmentApiTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        DB::table('equipos')->delete();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_lists_the_complete_inventory(): void
    {
        $this->getJson('/api/equipos')->assertOk()->assertJsonCount(8)
            ->assertJsonStructure(['*' => ['id', 'codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega']])
            ->assertJsonPath('0.codigo', 'EQ001')
            ->assertJsonPath('0.fecha_entrega', '2026-01-15')
            ->assertJsonPath('1.codigo', 'EQ002')
            ->assertJsonPath('1.cliente', null);
    }

    public function test_checks_codes_in_first_seen_order(): void
    {
        $this->postJson('/api/validar-equipos', [
            'codigos' => [' EQ002 ', 'EQ999', 'EQ001', 'EQ002', 'eq001'],
        ])->assertOk()->assertExactJson([
            'encontrados' => ['EQ002', 'EQ001'],
            'no_encontrados' => ['EQ999', 'eq001'],
        ]);
    }

    public function test_partial_lookup_treats_wildcards_as_text(): void
    {
        $this->postJson('/api/validar-equipos', [
            'codigos' => ['eq', '002', '%', '_', 'EQ999'],
            'partial' => true,
        ])->assertOk()->assertExactJson([
            'encontrados' => ['eq', '002'],
            'no_encontrados' => ['%', '_', 'EQ999'],
        ]);
    }

    public function test_registers_equipment_once(): void
    {
        $input = ['codigo' => 'NEW-001', 'tipo' => 'Laptop', 'estado' => 'Available'];
        $this->postJson('/api/equipos', $input)->assertCreated()->assertJsonStructure(['id']);
        $this->assertDatabaseHas('equipos', $input);
        $this->postJson('/api/equipos', $input)->assertJsonValidationErrors('codigo');
    }

    public function test_empty_inventory(): void
    {
        DB::table('equipos')->delete();
        $this->getJson('/api/equipos')->assertExactJson([]);
        $this->postJson('/api/validar-equipos', ['codigos' => ['EQ001']])
            ->assertExactJson(['encontrados' => [], 'no_encontrados' => ['EQ001']]);
    }

    public function test_rejects_invalid_batches(): void
    {
        foreach ([null, [], 'EQ001', ['  '], [42], [str_repeat('a', 65)], array_fill(0, 1001, 'X')] as $codes) {
            $this->postJson('/api/validar-equipos', ['codigos' => $codes])
                ->assertUnprocessable()->assertJsonStructure(['errors']);
        }
    }
}
