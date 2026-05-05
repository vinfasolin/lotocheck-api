<?php

namespace Tests\Unit\Lottery;

use App\Actions\Games\GenerateLotomaniaMirrorAction;
use App\Services\Lottery\Rules\LotomaniaRule;
use Tests\TestCase;

class LotomaniaRuleTest extends TestCase
{
    public function test_identifica_zero_acertos_como_premio(): void
    {
        $rule = new LotomaniaRule();

        $played = array_map(fn (int $n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT), range(0, 49));
        $drawn = array_map(fn (int $n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT), range(50, 69));

        $result = $rule->compare($played, $drawn);

        $this->assertTrue($result->hasPrize);
        $this->assertSame(0, $result->hitsCount);
    }

    public function test_gera_espelho_com_cinquenta_numeros_restantes(): void
    {
        $action = new GenerateLotomaniaMirrorAction();
        $played = array_map(fn (int $n) => str_pad((string) $n, 2, '0', STR_PAD_LEFT), range(0, 49));

        $mirror = $action->execute($played);

        $this->assertCount(50, $mirror);
        $this->assertSame('50', $mirror[0]);
        $this->assertSame('99', $mirror[49]);
    }
}
