<?php

namespace Tests\Unit;

use App\Enums\Niveau;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NiveauTest extends TestCase
{
    /**
     * @return array<string, array{0: Niveau, 1: string}>
     */
    public static function niveauxEtCycles(): array
    {
        return [
            'L1' => [Niveau::L1, 'licence'],
            'L2' => [Niveau::L2, 'licence'],
            'L3' => [Niveau::L3, 'licence'],
            'M1' => [Niveau::M1, 'master'],
            'M2' => [Niveau::M2, 'master'],
        ];
    }

    #[DataProvider('niveauxEtCycles')]
    public function test_cycle_returns_the_expected_cycle(Niveau $niveau, string $cycleAttendu): void
    {
        $this->assertSame($cycleAttendu, $niveau->cycle());
    }

    public function test_du_cycle_returns_only_the_cases_of_that_cycle(): void
    {
        $this->assertSame([Niveau::L1, Niveau::L2, Niveau::L3], Niveau::duCycle('licence'));
        $this->assertSame([Niveau::M1, Niveau::M2], Niveau::duCycle('master'));
    }
}
