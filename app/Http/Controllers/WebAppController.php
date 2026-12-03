<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Support\AppIcon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * افزودن سیستم به صفحه‌ی موبایل (2.2.1): manifest و آیکن. هر دو عمومی‌اند (پیش از ورود هم لازم است)
 * و جز نام مکتب و لوگو چیزی نمی‌دهند — همان چیزی که صفحه‌ی ورود هم نشان می‌دهد.
 */
class WebAppController extends Controller
{
    public function manifest(): JsonResponse
    {
        $name = trim((string) Setting::get('school_name')) ?: __('app.name');

        return response()->json([
            'name' => $name,
            'short_name' => __('app.short_name'),
            'description' => __('app.name'),
            'lang' => 'fa',
            'dir' => 'rtl',
            'start_url' => route('dashboard'),
            'scope' => url('/').'/',
            'display' => 'standalone',
            'background_color' => '#ffffff',
            'theme_color' => '#1f6f5c',
            'icons' => collect([192, 512])->map(fn (int $size) => [
                'src' => route('app.icon', $size), 'sizes' => $size.'x'.$size, 'type' => 'image/png', 'purpose' => 'any',
            ])->all(),
        ], 200, ['Content-Type' => 'application/manifest+json', 'Cache-Control' => 'public, max-age=3600'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function icon(int $size): Response|BinaryFileResponse
    {
        abort_unless(in_array($size, AppIcon::SIZES, true), 404);
        $headers = ['Content-Type' => 'image/png', 'Cache-Control' => 'public, max-age=86400', 'X-Content-Type-Options' => 'nosniff'];

        $png = AppIcon::fromSchoolLogo($size);

        return $png !== null ? response($png, 200, $headers) : response()->file(AppIcon::staticPath($size), $headers);
    }
}
