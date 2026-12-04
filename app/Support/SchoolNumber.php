<?php

namespace App\Support;

/**
 * شکل نمبر اساس دانش‌آموز و کد کارمند (بدون پایگاه داده؛ پرس‌وجو در NumberingService).
 *
 * سالانه (پیش‌فرض): سه رقم آخر سال شمسی + مسلسل همان سال با صفر اول. ۱۴۰۵ ← «۴۰۵۰۰۱» (دانش‌آموز، ۳ رقم)
 * و «۴۰۵۰۱» (کارمند، ۲ رقم). اگر مسلسل از عرض بگذرد، رقم بیشتر می‌گیرد (۴۰۵۱۰۰۰) و تکراری نمی‌شود.
 * مسلسل: یک عدد پیوسته (بزرگ‌ترین عدد + ۱)، مثل نسخه‌های قبل.
 */
final class SchoolNumber
{
    public const YEARLY = 'yearly';

    public const SERIAL = 'serial';

    public const FORMATS = [self::YEARLY, self::SERIAL];

    public const STUDENT_WIDTH = 3;

    public const STAFF_WIDTH = 2;

    /** شکل تنظیم‌شده (کلید `number_format`؛ مقدار ناشناخته = سالانه) */
    public static function format(?string $setting): string
    {
        return in_array($setting, self::FORMATS, true) ? $setting : self::YEARLY;
    }

    /** ۱۴۰۵ ← «405»؛ ۱۴۰۰ ← «400» */
    public static function yearPrefix(int $jalaliYear): string
    {
        return str_pad((string) ($jalaliYear % 1000), 3, '0', STR_PAD_LEFT);
    }

    public static function compose(string $prefix, int $serial, int $width): string
    {
        return $prefix.str_pad((string) $serial, $width, '0', STR_PAD_LEFT);
    }

    /** الگوی MySQL برای نمبرهای همین سال: پیشوند و دست‌کم به اندازه‌ی عرض رقم */
    public static function pattern(string $prefix, int $width): string
    {
        return '^'.$prefix.'[0-9]{'.$width.',}$';
    }

    /**
     * نمبر بعدی از روی نمبرهای موجود همین سال (هر چه با پیشوند و دست‌کم عرض رقم شروع شود).
     *
     * @param  iterable<string>  $existing
     */
    public static function next(iterable $existing, string $prefix, int $width): string
    {
        $max = 0;
        $regex = '/'.self::pattern($prefix, $width).'/';
        foreach ($existing as $number) {
            $number = (string) $number;
            if (preg_match($regex, $number)) {
                $max = max($max, (int) substr($number, strlen($prefix)));
            }
        }

        return self::compose($prefix, $max + 1, $width);
    }

    /** مسلسل: بزرگ‌ترین عدد خالص + ۱ */
    public static function nextSerial(?int $max, int $start = 1): string
    {
        return (string) max(((int) $max) + 1, $start);
    }
}
