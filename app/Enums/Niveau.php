<?php

namespace App\Enums;

enum Niveau: string
{
    case L1 = 'L1';
    case L2 = 'L2';
    case L3 = 'L3';
    case M1 = 'M1';
    case M2 = 'M2';

    public function cycle(): string
    {
        return match ($this) {
            self::L1, self::L2, self::L3 => 'licence',
            self::M1, self::M2 => 'master',
        };
    }

    public function libelle(): string
    {
        return match ($this) {
            self::L1 => 'Licence 1',
            self::L2 => 'Licence 2',
            self::L3 => 'Licence 3',
            self::M1 => 'Master 1',
            self::M2 => 'Master 2',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $niveau): array => [$niveau->value => $niveau->libelle()])
            ->all();
    }

    /**
     * @return array<int, self>
     */
    public static function duCycle(string $cycle): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $niveau): bool => $niveau->cycle() === $cycle,
        ));
    }
}
