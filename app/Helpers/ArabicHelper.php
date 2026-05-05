<?php

namespace App\Helpers;

class ArabicHelper
{
    /**
     * Fix Arabic text direction for PDF generation
     * Wraps Arabic text with Unicode directional marks
     */
    public static function fixArabic($text)
    {
        if (!$text) {
            return $text;
        }
        
        // Unicode Right-to-Left Embedding
        $rtlMark = "\u{202A}";  // LRE - Left-to-Right Embedding
        $rtlEnd = "\u{202C}";   // PDF - Pop Directional Formatting
        
        // Check if text contains Arabic characters
        if (preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
            return $rtlMark . $text . $rtlEnd;
        }
        
        return $text;
    }
    
    /**
     * Reverse Arabic text character by character
     */
    public static function reverseArabic($text)
    {
        if (!$text) {
            return $text;
        }
        
        // Split into characters
        $chars = mb_str_split($text, 1, 'UTF-8');
        
        // Reverse order
        $reversed = array_reverse($chars);
        
        // Join back
        return implode('', $reversed);
    }
    
    /**
     * Convert number to Arabic words (Arabic numeral to text)
     */
    public static function convertToArabic($number)
    {
        $number = round($number, 2);
        $integerPart = floor($number);
        $decimalPart = round(($number - $integerPart) * 100);
        
        $ones = [
            0 => 'صفر', 1 => 'واحد', 2 => 'اثنان', 3 => 'ثلاثة', 4 => 'أربعة',
            5 => 'خمسة', 6 => 'ستة', 7 => 'سبعة', 8 => 'ثمانية', 9 => 'تسعة',
            10 => 'عشرة', 11 => 'أحد عشر', 12 => 'اثنا عشر', 13 => 'ثلاثة عشر',
            14 => 'أربعة عشر', 15 => 'خمسة عشر', 16 => 'ستة عشر', 17 => 'سبعة عشر',
            18 => 'ثمانية عشر', 19 => 'تسعة عشر'
        ];
        
        $tens = [
            2 => 'عشرون', 3 => 'ثلاثون', 4 => 'أربعون', 5 => 'خمسون',
            6 => 'ستون', 7 => 'سبعون', 8 => 'ثمانون', 9 => 'تسعون'
        ];
        
        $hundreds = [
            1 => 'مائة', 2 => 'مئتان', 3 => 'ثلاثمائة', 4 => 'أربعمائة',
            5 => 'خمسمائة', 6 => 'ستمائة', 7 => 'سبعمائة', 8 => 'ثمانمائة', 9 => 'تسعمائة'
        ];
        
        $thousands = ['ألف', 'ألاف'];
        
        $result = self::convertNumberToWordsInternal($integerPart, $ones, $tens, $hundreds, $thousands);
        
        if ($decimalPart > 0) {
            $result .= ' و ' . self::convertNumberToWordsInternal($decimalPart, $ones, $tens, $hundreds, $thousands) . ' هللة';
        }
        
        return $result . ' جنية مصرى';
    }
    
    /**
     * Internal function to convert number to Arabic words
     */
    private static function convertNumberToWordsInternal($num, $ones, $tens, $hundreds, $thousands)
    {
        if ($num == 0) return '';
        
        if ($num < 20) {
            return $ones[$num];
        }
        
        if ($num < 100) {
            $ten = floor($num / 10);
            $one = $num % 10;
            if ($one == 0) {
                return $tens[$ten];
            }
            return $ones[$one] . ' و ' . $tens[$ten];
        }
        
        if ($num < 1000) {
            $hundred = floor($num / 100);
            $remainder = $num % 100;
            if ($remainder == 0) {
                return $hundreds[$hundred];
            }
            return $hundreds[$hundred] . ' و ' . self::convertNumberToWordsInternal($remainder, $ones, $tens, $hundreds, $thousands);
        }
        
        if ($num < 1000000) {
            $thousand = floor($num / 1000);
            $remainder = $num % 1000;
            
            if ($thousand == 1) {
                $word = $thousands[0];
            } elseif ($thousand == 2) {
                $word = 'ألفان';
            } elseif ($thousand > 2 && $thousand < 11) {
                $word = self::convertNumberToWordsInternal($thousand, $ones, $tens, $hundreds, $thousands) . ' ' . $thousands[1];
            } else {
                $word = self::convertNumberToWordsInternal($thousand, $ones, $tens, $hundreds, $thousands) . ' ' . $thousands[0];
            }
            
            if ($remainder == 0) {
                return $word;
            }
            return $word . ' و ' . self::convertNumberToWordsInternal($remainder, $ones, $tens, $hundreds, $thousands);
        }
        
        $million = floor($num / 1000000);
        $remainder = $num % 1000000;
        
        if ($million == 1) {
            $word = 'مليون';
        } elseif ($million == 2) {
            $word = 'مليونان';
        } elseif ($million > 2 && $million < 11) {
            $word = self::convertNumberToWordsInternal($million, $ones, $tens, $hundreds, $thousands) . ' ملايين';
        } else {
            $word = self::convertNumberToWordsInternal($million, $ones, $tens, $hundreds, $thousands) . ' مليون';
        }
        
        if ($remainder == 0) {
            return $word;
        }
        return $word . ' و ' . self::convertNumberToWordsInternal($remainder, $ones, $tens, $hundreds, $thousands);
    }
}
