<?php

namespace App\Support;

final class DisplayFormat
{
    private const COUNT_UNITS = [
        'piece' => ['piece', 'pieces'],
        'pieces' => ['piece', 'pieces'],
        'pc' => ['piece', 'pieces'],
        'pcs' => ['piece', 'pieces'],
        'pack' => ['pack', 'packs'],
        'packs' => ['pack', 'packs'],
        'box' => ['box', 'boxes'],
        'boxes' => ['box', 'boxes'],
        'bottle' => ['bottle', 'bottles'],
        'bottles' => ['bottle', 'bottles'],
        'bundle' => ['bundle', 'bundles'],
        'bundles' => ['bundle', 'bundles'],
    ];

    private const MEASURE_UNITS = [
        'kg' => 'kg',
        'g' => 'g',
        'l' => 'L',
        'ml' => 'mL',
    ];

    public static function quantity(mixed $value, bool $groupThousands = true): string
    {
        $formatted = rtrim(rtrim(number_format((float) ($value ?? 0), 2, '.', $groupThousands ? ',' : ''), '0'), '.');

        return $formatted === '-0' ? '0' : $formatted;
    }

    public static function quantityWithUnit(mixed $value, ?string $unit): string
    {
        $quantity = self::quantity($value);
        $unit = trim((string) $unit);

        if ($unit === '') {
            return $quantity;
        }

        $normalizedUnit = strtolower($unit);
        $numericQuantity = round((float) ($value ?? 0), 2);

        if (isset(self::COUNT_UNITS[$normalizedUnit])) {
            [$singular, $plural] = self::COUNT_UNITS[$normalizedUnit];

            return $quantity.' '.(abs($numericQuantity) === 1.0 ? $singular : $plural);
        }

        return $quantity.' '.(self::MEASURE_UNITS[$normalizedUnit] ?? $unit);
    }
}
