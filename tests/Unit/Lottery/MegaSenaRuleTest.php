<?php

namespace Tests\Unit\Lottery;

use App\Services\Lottery\Rules\MegaSenaRule;
use Tests\TestCase;

class MegaSenaRuleTest extends TestCase
{
    public function test_identifica_quadra_como_premio(): void
    {
        $rule = new MegaSenaRule();

        $result = $rule->compare(
            ['01', '02', '03', '04', '10', '11'],
            ['01', '02', '03', '04', '05', '06'],
        );

        $this->assertTrue($result->hasPrize);
        $this->assertSame(4, $result->hitsCount);
    }
}
