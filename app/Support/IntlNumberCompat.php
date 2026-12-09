<?php

namespace Illuminate\Support;

use Illuminate\Support\Traits\Macroable;
use NumberFormatter;

if (! class_exists(Number::class, false)) {
    class Number
    {
        use Macroable;

        protected static $locale = 'en';

        protected static $currency = 'USD';

        public static function format(int|float $number, ?int $precision = null, ?int $maxPrecision = null, ?string $locale = null)
        {
            if (extension_loaded('intl')) {
                $formatter = new NumberFormatter($locale ?? static::$locale, NumberFormatter::DECIMAL);

                if (! is_null($maxPrecision)) {
                    $formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, $maxPrecision);
                } elseif (! is_null($precision)) {
                    $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $precision);
                }

                return $formatter->format($number);
            }

            $loc = strtolower((string) ($locale ?? static::$locale));
            $isId = str_starts_with($loc, 'id');
            $dec = $isId ? ',' : '.';
            $thou = $isId ? '.' : ',';

            if (! is_null($precision)) {
                return number_format((float) $number, $precision, $dec, $thou);
            }

            $max = $maxPrecision ?? 3;
            $formatted = number_format((float) $number, $max, $dec, $thou);

            if ($max > 0) {
                $formatted = rtrim($formatted, '0');
                $formatted = rtrim($formatted, $dec);
            }

            return $formatted;
        }

        public static function spell(int|float $number, ?string $locale = null, ?int $after = null, ?int $until = null)
        {
            if (extension_loaded('intl')) {
                if (! is_null($after) && $number <= $after) {
                    return static::format($number, locale: $locale);
                }

                if (! is_null($until) && $number >= $until) {
                    return static::format($number, locale: $locale);
                }

                $formatter = new NumberFormatter($locale ?? static::$locale, NumberFormatter::SPELLOUT);

                return $formatter->format($number);
            }

            return (string) static::format($number, locale: $locale);
        }

        public static function ordinal(int|float $number, ?string $locale = null)
        {
            if (extension_loaded('intl')) {
                $formatter = new NumberFormatter($locale ?? static::$locale, NumberFormatter::ORDINAL);

                return $formatter->format($number);
            }

            $loc = strtolower((string) ($locale ?? static::$locale));
            if (str_starts_with($loc, 'id')) {
                return 'ke-' . (int) $number;
            }

            $n = (int) $number;
            $mod100 = $n % 100;
            if ($mod100 >= 11 && $mod100 <= 13) {
                return $n . 'th';
            }

            return match ($n % 10) {
                1 => $n . 'st',
                2 => $n . 'nd',
                3 => $n . 'rd',
                default => $n . 'th',
            };
        }

        public static function spellOrdinal(int|float $number, ?string $locale = null)
        {
            if (extension_loaded('intl')) {
                $formatter = new NumberFormatter($locale ?? static::$locale, NumberFormatter::SPELLOUT);
                $formatter->setTextAttribute(NumberFormatter::DEFAULT_RULESET, '%spellout-ordinal');

                return $formatter->format($number);
            }

            return static::ordinal($number, $locale);
        }

        public static function percentage(int|float $number, int $precision = 0, ?int $maxPrecision = null, ?string $locale = null)
        {
            if (extension_loaded('intl')) {
                $formatter = new NumberFormatter($locale ?? static::$locale, NumberFormatter::PERCENT);

                if (! is_null($maxPrecision)) {
                    $formatter->setAttribute(NumberFormatter::MAX_FRACTION_DIGITS, $maxPrecision);
                } else {
                    $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $precision);
                }

                return $formatter->format($number / 100);
            }

            return static::format($number, $precision, $maxPrecision, $locale) . '%';
        }

        public static function currency(int|float $number, string $in = '', ?string $locale = null, ?int $precision = null)
        {
            if (extension_loaded('intl')) {
                $formatter = new NumberFormatter($locale ?? static::$locale, NumberFormatter::CURRENCY);

                if (! is_null($precision)) {
                    $formatter->setAttribute(NumberFormatter::FRACTION_DIGITS, $precision);
                }

                return $formatter->formatCurrency($number, ! empty($in) ? $in : static::$currency);
            }

            $curr = strtoupper(! empty($in) ? $in : static::$currency);
            if ($curr === 'IDR') {
                return 'Rp ' . static::format($number, $precision ?? 0, null, $locale ?? 'id');
            }

            return $curr . ' ' . static::format($number, $precision ?? 2, null, $locale);
        }

        public static function fileSize(int|float $bytes, int $precision = 0, ?int $maxPrecision = null)
        {
            $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];

            for ($i = 0; ($bytes / 1024) > 0.9 && ($i < count($units) - 1); $i++) {
                $bytes /= 1024;
            }

            return sprintf('%s %s', static::format($bytes, $precision, $maxPrecision), $units[$i]);
        }

        public static function abbreviate(int|float $number, int $precision = 0, ?int $maxPrecision = null)
        {
            return static::forHumans($number, $precision, $maxPrecision, abbreviate: true);
        }

        public static function forHumans(int|float $number, int $precision = 0, ?int $maxPrecision = null, bool $abbreviate = false)
        {
            return static::summarize($number, $precision, $maxPrecision, $abbreviate ? [
                3 => 'K',
                6 => 'M',
                9 => 'B',
                12 => 'T',
                15 => 'Q',
            ] : [
                3 => ' thousand',
                6 => ' million',
                9 => ' billion',
                12 => ' trillion',
                15 => ' quadrillion',
            ]);
        }

        protected static function summarize(int|float $number, int $precision = 0, ?int $maxPrecision = null, array $units = [])
        {
            if (empty($units)) {
                $units = [
                    3 => 'K',
                    6 => 'M',
                    9 => 'B',
                    12 => 'T',
                    15 => 'Q',
                ];
            }

            switch (true) {
                case floatval($number) === 0.0:
                    return $precision > 0 ? static::format(0, $precision, $maxPrecision) : '0';
                case $number < 0:
                    return sprintf('-%s', static::summarize(abs($number), $precision, $maxPrecision, $units));
                case $number >= 1e15:
                    return sprintf('%s'.end($units), static::summarize($number / 1e15, $precision, $maxPrecision, $units));
            }

            $numberExponent = floor(log10($number));
            $displayExponent = $numberExponent - ($numberExponent % 3);
            $number /= pow(10, $displayExponent);

            return trim(sprintf('%s%s', static::format($number, $precision, $maxPrecision), $units[$displayExponent] ?? ''));
        }

        public static function clamp(int|float $number, int|float $min, int|float $max)
        {
            return min(max($number, $min), $max);
        }

        public static function pairs(int|float $to, int|float $by, int|float $offset = 1)
        {
            $output = [];

            for ($lower = 0; $lower < $to; $lower += $by) {
                $upper = $lower + $by;

                if ($upper > $to) {
                    $upper = $to;
                }

                $output[] = [$lower + $offset, $upper];
            }

            return $output;
        }

        public static function trim(int|float $number)
        {
            return json_decode(json_encode($number));
        }

        public static function withLocale(string $locale, callable $callback)
        {
            $previousLocale = static::$locale;

            static::useLocale($locale);

            return tap($callback(), fn () => static::useLocale($previousLocale));
        }

        public static function withCurrency(string $currency, callable $callback)
        {
            $previousCurrency = static::$currency;

            static::useCurrency($currency);

            return tap($callback(), fn () => static::useCurrency($previousCurrency));
        }

        public static function useLocale(string $locale)
        {
            static::$locale = $locale;
        }

        public static function useCurrency(string $currency)
        {
            static::$currency = $currency;
        }

        public static function defaultLocale()
        {
            return static::$locale;
        }

        public static function defaultCurrency()
        {
            return static::$currency;
        }
    }
}
