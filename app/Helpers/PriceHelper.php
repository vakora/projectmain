<?php

namespace App\Helpers;

class PriceHelper
{
    /**
     * Format price with thousand separators (Persian/Farsi style)
     *
     * @param int|float|null $price
     * @param bool $showCurrency
     * @return string
     */
    public static function format($price, bool $showCurrency = true): string
    {
        if ($price === null || $price === '') {
            return $showCurrency ? '0 ریال' : '0';
        }

        $formatted = number_format((int) $price, 0, '.', ',');

        return $showCurrency ? $formatted . ' ریال' : $formatted;
    }

    /**
     * Format to Toman (divide by 10)
     *
     * @param int|float|null $price
     * @param bool $showCurrency
     * @return string
     */
    public static function toToman($price, bool $showCurrency = true): string
    {
        if ($price === null || $price === '') {
            return $showCurrency ? '0 تومان' : '0';
        }

        $toman = (int) $price / 10;
        $formatted = number_format($toman, 0, '.', ',');

        return $showCurrency ? $formatted . ' تومان' : $formatted;
    }

    /**
     * Calculate discount percentage
     *
     * @param int $originalPrice
     * @param int $salePrice
     * @return float
     */
    public static function discountPercentage(int $originalPrice, int $salePrice): float
    {
        if ($originalPrice <= 0 || $salePrice >= $originalPrice) {
            return 0;
        }

        return round((($originalPrice - $salePrice) / $originalPrice) * 100, 2);
    }

    /**
     * Parse formatted price string to integer
     * Example: "1,500,000" -> 1500000
     *
     * @param string $formattedPrice
     * @return int
     */
    public static function parse(string $formattedPrice): int
    {
        return (int) str_replace(',', '', $formattedPrice);
    }
}
