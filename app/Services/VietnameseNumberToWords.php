<?php

namespace App\Services;

class VietnameseNumberToWords
{
    private static $digits = ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín'];
    private static $units = ['', 'nghìn', 'triệu', 'tỷ', 'nghìn tỷ', 'triệu tỷ'];

    public static function convert($number): string
    {
        $number = (float)$number;
        if ($number == 0) {
            return 'Không đồng';
        }

        $numberStr = number_format($number, 0, '', '');
        $groups = [];
        while (strlen($numberStr) > 0) {
            $groups[] = substr($numberStr, max(0, strlen($numberStr) - 3));
            $numberStr = substr($numberStr, 0, max(0, strlen($numberStr) - 3));
        }

        $result = [];
        for ($i = 0; $i < count($groups); $i++) {
            $groupVal = (int)$groups[$i];
            if ($groupVal > 0) {
                $groupText = self::readThreeDigits($groups[$i], $i < count($groups) - 1);
                $unit = self::$units[$i];
                $result[] = trim("{$groupText} {$unit}");
            }
        }

        $result = array_reverse($result);
        $text = implode(' ', $result) . ' đồng chẵn';
        $text = preg_replace('/\s+/', ' ', $text);

        return mb_strtoupper(mb_substr($text, 0, 1)) . mb_substr($text, 1);
    }

    private static function readThreeDigits(string $str, bool $hasHigher): string
    {
        $num = (int)$str;
        $h = (int)floor($num / 100);
        $t = (int)floor(($num % 100) / 10);
        $u = $num % 10;

        $res = [];
        if ($h > 0 || $hasHigher) {
            $res[] = self::$digits[$h] . ' trăm';
        }

        if ($t > 1) {
            $res[] = self::$digits[$t] . ' mươi';
            if ($u == 1) $res[] = 'mốt';
            elseif ($u == 5) $res[] = 'lăm';
            elseif ($u > 0) $res[] = self::$digits[$u];
        } elseif ($t == 1) {
            $res[] = 'mười';
            if ($u == 1) $res[] = 'một';
            elseif ($u == 5) $res[] = 'lăm';
            elseif ($u > 0) $res[] = self::$digits[$u];
        } elseif ($t == 0 && $u > 0) {
            if ($h > 0 || $hasHigher) $res[] = 'lẻ';
            $res[] = self::$digits[$u];
        }

        return implode(' ', $res);
    }
}
