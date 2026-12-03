<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

/**
 * آیکن صفحه‌ی موبایل (Add to Home screen) و manifest (2.2.1).
 * اگر لوگوی مکتب بارگذاری شده و افزونه‌ی GD هست: لوگو وسط یک مربع سفید با حاشیه (هر اندازه‌ی لوگو مربع می‌شود)؛
 * در غیر آن آیکن ثابت سیستم از public/assets/icons. هیچ فایلی ذخیره نمی‌شود.
 */
final class AppIcon
{
    /** اندازه‌هایی که ساخته می‌شوند (۱۸۰ برای آیفون، ۱۹۲ و ۵۱۲ برای اندروید) */
    public const SIZES = [180, 192, 512];

    public static function staticPath(int $size): string
    {
        return public_path('assets/icons/app-'.$size.'.png');
    }

    /** PNG لوگوی مکتب در اندازه‌ی خواسته‌شده، یا null (لوگو نیست، خراب است یا GD نیست) */
    public static function fromSchoolLogo(int $size): ?string
    {
        $path = (string) Setting::get('logo_path');
        if (! PrivateFiles::exists($path) || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $logo = @imagecreatefromstring((string) Storage::disk('local')->get($path));
        if ($logo === false) {
            return null;
        }

        $canvas = imagecreatetruecolor($size, $size);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));

        // لوگو در ۷۶٪ میانی (جای امن آیکن گرد اندروید)، نسبت طول و عرض حفظ می‌شود
        $box = (int) round($size * 0.76);
        $w = imagesx($logo);
        $h = imagesy($logo);
        $scale = min($box / $w, $box / $h);
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));
        imagecopyresampled($canvas, $logo, intdiv($size - $nw, 2), intdiv($size - $nh, 2), 0, 0, $nw, $nh, $w, $h);

        ob_start();
        imagepng($canvas);
        $png = (string) ob_get_clean();
        imagedestroy($logo);
        imagedestroy($canvas);

        return $png;
    }
}
