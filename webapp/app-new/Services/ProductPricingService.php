<?php

namespace App\Services;

use App\Models\Product;

class ProductPricingService
{
    public static function calculate(Product $product): array
    {
        $price = (float) $product->price;

        if ($price <= 0) {
            return [
                'status' => 'rejected',
                'min_price' => 0,
                'price' => 0
            ];
        }

        if ($product->serial_missing === true) {
            return [
                'status' => 'rejected',
                'min_price' => 0,
                'price' => 0
            ];
        }

        if ($product->odor_damage === 'severe') {
            return [
                'status' => 'rejected',
                'min_price' => 0,
                'price' => 0
            ];
        }

        /* CONDITION */
        $conditionMultiplier = [
            'new_unused' => 0.95,
            'excellent'  => 0.85,
            'very_good'  => 0.72,
            'good'       => 0.58,
            'fair'       => 0.40,
            'bad'        => 0.20,
        ];

        $price *= $conditionMultiplier[$product->conditions] ?? 1;

        /* DOCUMENTATION */
        $price *= $product->has_original_bill ? 1.10 : 0.90;
        $price *= $product->has_auth_card ? 1.07 : 1;
        $price *= $product->has_dust_bag ? 1.03 : 1;
        $price *= $product->has_box ? 1.02 : 1;

        /* DAMAGE */
        $price *= $product->strap_missing ? 0.80 : 1;
        $price *= $product->hardware_broken ? 0.60 : 1;
        $price *= $product->interior_stain ? 0.85 : 1;

        if ($product->odor_damage === 'minor') {
            $price *= 0.75;
        }

        /* AGE */
        $ageMultiplier = [
            '0_1'     => 0.98,
            '1_3'     => 0.90,
            '3_5'     => 0.75,
            '5_10'    => 0.55,
            '10_plus' => 0.40,
        ];

        $price *= $ageMultiplier[$product->age_group] ?? 1;

        return [
            'status'    => 'approved',
            'min_price' => round($price * 0.95),
            'price'     => round($price * 1.05),
        ];
    }
}
