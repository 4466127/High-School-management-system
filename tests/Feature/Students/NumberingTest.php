<?php

namespace Tests\Feature\Students;

use App\Enums\Role;
use App\Models\Letter;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use App\Services\NumberingService;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Database\Seeders\DemoNumberingSeeder;
use Tests\TestCase;

/** 2.3.0: نمبر اساس «سال شمولیت + مسلسل» و کد کارمند «سال تقرر + مسلسل» */
class NumberingTest extends TestCase
{
    private User $office;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-04 10:00:00');
        CarbonImmutable::setTestNow('2026-12-04 10:00:00');
        $this->office = $this->userWithRole(Role::Office);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        CarbonImmutable::setTestNow();
        parent::tearDown();
    }

    private function student(array $extra = []): Student
    {
        $this->actingAs($this->office)->post('/students', $extra + [
            'first_name' => 'احمد', 'father_name' => 'محمود', 'gender' => 'male',
        ])->assertRedirect();

        return Student::latest('id')->firstOrFail();
    }

    public function test_new_students_get_admission_year_and_serial(): void
    {
        $first = $this->student(['admission_date' => '۱۴۰۵/۰۱/۱۵']);
        $second = $this->student(['admission_date' => '۱۴۰۵/۰۸/۰۱']);
        $older = $this->student(['admission_date' => '۱۴۰۳/۰۷/۰۱']);
        $today = $this->student();   // بی تاریخ ← امروز (قوس ۱۴۰۵)

        $this->assertSame('405001', $first->admission_no);
        $this->assertSame('405002', $second->admission_no);
        $this->assertSame('403001', $older->admission_no);
        $this->assertSame('405003', $today->admission_no);
    }

    public function test_form_shows_next_number_and_manual_number_is_kept(): void
    {
        $this->actingAs($this->office)->get('/students/create')->assertOk()->assertSee('۴۰۵۰۰۱')->assertSee('سه رقم اول سال شمولیت');

        $manual = $this->student(['admission_no' => '875']);
        $this->assertSame('875', $manual->admission_no);
        $this->assertSame('405001', $this->student()->admission_no);
    }

    public function test_year_follows_the_academic_year_that_started_earlier(): void
    {
        // مکتب گرمسیر: سال تحصیلی ۱۴۰۵ از سنبله ۱۴۰۵ تا سرطان ۱۴۰۶
        $this->makeYear('1405', '2026-08-23', '2027-07-22');

        $this->assertSame(1405, app(NumberingService::class)->admissionYear('2027-04-10'));   // حمل ۱۴۰۶
        $this->assertSame(1406, app(NumberingService::class)->admissionYear('2027-08-01'));   // بیرون از سال ثبت‌شده
    }

    public function test_deleted_students_keep_their_number_taken(): void
    {
        $student = $this->student();
        $student->delete();

        $this->assertSame('405002', $this->student()->admission_no);
    }

    public function test_serial_setting_keeps_the_old_behaviour(): void
    {
        Setting::put('number_format', 'serial');
        Student::factory()->create(['admission_no' => '1025']);

        $this->assertSame('1026', $this->student()->admission_no);
        $this->actingAs($this->office)->get('/students/create')->assertOk()->assertDontSee('سه رقم اول سال شمولیت');
    }

    public function test_settings_page_saves_number_format(): void
    {
        $admin = $this->userWithRole(Role::Admin);
        $this->actingAs($admin)->get('/settings/school')->assertOk()->assertSee('نمبر اساس و کد کارمند');

        $this->actingAs($admin)->put('/settings/school', [
            'school_name' => 'مکتب آزمایشی', 'school_type' => 'government', 'number_format' => 'serial',
            'pass_percent' => 40, 'conditional_max_failed_subjects' => 2, 'deprivation_absence_days' => 0, 'absence_alert_days' => 10,
            'grade_a_min' => 90, 'grade_b_min' => 75, 'grade_c_min' => 60,
        ])->assertSessionHasNoErrors();
        $this->assertSame('serial', Setting::get('number_format'));

        $this->actingAs($admin)->put('/settings/school', ['number_format' => 'other'])->assertSessionHasErrors('number_format');
    }

    public function test_staff_get_hire_year_code_and_official_code(): void
    {
        $base = ['staff_type' => 'teacher', 'gender' => 'male'];
        $this->actingAs($this->office)->get('/staff/create')->assertOk()->assertSee('۴۰۵۰۱');

        $this->actingAs($this->office)->post('/staff', $base + ['first_name' => 'الف', 'hire_date' => '۱۴۰۰/۰۷/۰۱', 'official_code' => 'MOE-77'])->assertRedirect();
        $this->actingAs($this->office)->post('/staff', $base + ['first_name' => 'ب', 'hire_date' => '۱۴۰۰/۰۹/۰۱'])->assertRedirect();
        $this->actingAs($this->office)->post('/staff', $base + ['first_name' => 'ج'])->assertRedirect();

        $this->assertSame('40001', Staff::where('first_name', 'الف')->value('staff_no'));
        $this->assertSame('MOE-77', Staff::where('first_name', 'الف')->value('official_code'));
        $this->assertSame('40002', Staff::where('first_name', 'ب')->value('staff_no'));
        $this->assertSame('40501', Staff::where('first_name', 'ج')->value('staff_no'));

        $member = Staff::where('first_name', 'الف')->firstOrFail();
        $this->actingAs($this->office)->get("/staff/{$member->id}")->assertOk()->assertSee('۴۰۰۰۱')->assertSee('MOE-77');
        $this->actingAs($this->office)->get('/staff?q=40002')->assertOk()->assertSee('ب')->assertDontSee('MOE-77');
    }

    public function test_staff_code_edit_is_unique_and_empty_keeps_it(): void
    {
        $base = ['staff_type' => 'teacher', 'gender' => 'male'];
        $this->actingAs($this->office)->post('/staff', $base + ['first_name' => 'الف'])->assertRedirect();
        $this->actingAs($this->office)->post('/staff', $base + ['first_name' => 'ب', 'staff_no' => 'T-9'])->assertRedirect();
        $member = Staff::where('first_name', 'الف')->firstOrFail();

        $this->actingAs($this->office)->put("/staff/{$member->id}", $base + ['first_name' => 'الف', 'staff_no' => 'T-9'])->assertSessionHasErrors('staff_no');
        $this->actingAs($this->office)->put("/staff/{$member->id}", $base + ['first_name' => 'الف', 'staff_no' => 'کد'])->assertSessionHasErrors('staff_no');

        $this->actingAs($this->office)->put("/staff/{$member->id}", $base + ['first_name' => 'الف', 'staff_no' => ''])->assertSessionHasNoErrors();
        $this->assertSame('40501', $member->fresh()->staff_no);

        $this->actingAs($this->office)->put("/staff/{$member->id}", $base + ['first_name' => 'الف', 'staff_no' => '۳۹۸۰۴'])->assertSessionHasNoErrors();
        $this->assertSame('39804', $member->fresh()->staff_no);
    }

    public function test_library_lookup_finds_staff_by_code(): void
    {
        $librarian = $this->userWithRole(Role::Librarian);
        $member = Staff::factory()->create(['staff_no' => '40507']);

        $this->actingAs($librarian)->get(route('library.loans.lookup', ['find' => '۴۰۵۰۷']))
            ->assertRedirect(route('library.borrowers.staff', $member));
    }

    public function test_demo_seeder_moves_old_numbers_to_new_shape_once(): void
    {
        $old = Student::factory()->create(['admission_no' => '1001', 'admission_date' => '2024-04-01']);   // حمل ۱۴۰۳
        $kept = Student::factory()->create(['admission_no' => '405001', 'admission_date' => '2026-04-01']);
        $manual = Student::factory()->create(['admission_no' => 'A-12']);
        $member = Staff::factory()->create(['staff_no' => null, 'hire_date' => '2019-10-01']);           // میزان ۱۳۹۸
        $letter = Letter::forceCreate([
            'direction' => 'outgoing', 'status' => 'draft', 'type' => 'general', 'letter_date' => '2026-12-01',
            'subject' => 'تصدیق', 'student_id' => $old->id, 'created_by' => $this->office->id,
            'body' => 'به نمبر اساس ۱۰۰۱، تاریخ ۱۴۰۵/۱۰/۰۱ و ۱۰۰۱۵',
        ]);

        $this->seed(DemoNumberingSeeder::class);
        $this->seed(DemoNumberingSeeder::class);

        $this->assertSame('403001', $old->fresh()->admission_no);
        $this->assertSame('405001', $kept->fresh()->admission_no);
        $this->assertSame('A-12', $manual->fresh()->admission_no);
        $this->assertSame('39801', $member->fresh()->staff_no);
        $this->assertSame('به نمبر اساس ۴۰۳۰۰۱، تاریخ ۱۴۰۵/۱۰/۰۱ و ۱۰۰۱۵', $letter->fresh()->body);
    }
}
