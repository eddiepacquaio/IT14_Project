<?php

use App\Support\DisplayFormat;

it('formats quantities without unnecessary decimal places', function () {
    expect(DisplayFormat::quantity('11.00'))->toBe('11')
        ->and(DisplayFormat::quantity('1.50'))->toBe('1.5')
        ->and(DisplayFormat::quantity('1000.25'))->toBe('1,000.25')
        ->and(DisplayFormat::quantity('1000.00', false))->toBe('1000');
});

it('formats quantities with countable and measured units', function () {
    expect(DisplayFormat::quantityWithUnit(11, 'piece'))->toBe('11 pieces')
        ->and(DisplayFormat::quantityWithUnit(1, 'pack'))->toBe('1 pack')
        ->and(DisplayFormat::quantityWithUnit('1.50', 'kg'))->toBe('1.5 kg')
        ->and(DisplayFormat::quantityWithUnit('2.25', 'L'))->toBe('2.25 L');
});
