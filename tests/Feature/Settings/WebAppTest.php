<?php

namespace Tests\Feature\Settings;

use App\Models\Setting;
use App\Support\PrivateFiles;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** 2.2.1: افزودن سیستم به صفحه‌ی موبایل — manifest، آیکن (لوگوی مکتب یا آیکن سیستم) و پیوندهای head */
class WebAppTest extends TestCase
{
    public function test_login_page_links_manifest_and_icons(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee(route('app.manifest'), false)
            ->assertSee(route('app.icon', 180), false)
            ->assertSee('rel="apple-touch-icon"', false);
    }

    public function test_manifest_is_public_and_starts_at_dashboard(): void
    {
        Setting::put('school_name', 'لیسه‌ی آزمایشی');

        $response = $this->get('/manifest.webmanifest')->assertOk()->assertHeader('Content-Type', 'application/manifest+json');
        $data = $response->json();
        $this->assertSame('لیسه‌ی آزمایشی', $data['name']);
        $this->assertSame(__('app.short_name'), $data['short_name']);
        $this->assertSame(route('dashboard'), $data['start_url']);
        $this->assertSame('rtl', $data['dir']);
        $this->assertSame([route('app.icon', 192), route('app.icon', 512)], array_column($data['icons'], 'src'));

        // مهمان از آیکن روی صفحه‌ی موبایل ← صفحه‌ی ورود
        $this->get($data['start_url'])->assertRedirect(route('login'));
    }

    public function test_icon_without_logo_is_the_system_icon(): void
    {
        Storage::fake('local');
        $response = $this->get('/app-icon-192.png')->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->assertSame(file_get_contents(public_path('assets/icons/app-192.png')), $response->getFile()->getContent());

        $this->get('/app-icon-100.png')->assertNotFound();
    }

    public function test_icon_with_logo_is_a_square_png_of_the_logo(): void
    {
        if (! function_exists('imagecreatefromstring')) {
            $this->markTestSkipped('GD');
        }
        Storage::fake('local');
        Setting::put('logo_path', PrivateFiles::store(UploadedFile::fake()->image('logo.png', 300, 120), 'school'));

        foreach ([180, 192, 512] as $size) {
            $png = $this->get('/app-icon-'.$size.'.png')->assertOk()->assertHeader('Content-Type', 'image/png')->getContent();
            [$w, $h] = getimagesizefromstring($png);
            $this->assertSame([$size, $size], [$w, $h]);
        }

        // لوگوی خراب ← آیکن سیستم، نه خطا
        Storage::disk('local')->put(Setting::get('logo_path'), 'not an image');
        $this->get('/app-icon-192.png')->assertOk()->assertHeader('Content-Type', 'image/png');
    }
}
