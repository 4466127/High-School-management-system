<?php

namespace Tests\Feature\Timetable;

use App\Enums\CourseSeason;
use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\CourseGroup;
use App\Models\Period;
use App\Models\Room;
use App\Models\Setting;
use App\Models\TimetableEntry;
use Database\Seeders\RolePermissionSeeder;
use Tests\Feature\Exams\ExamTestCase;

/** 2.2.0: کورس تقویتی و تقسیم اوقات مکتب یک اتاق یا یک معلم را هم‌زمان نمی‌گیرند (هر دو طرف). */
class CourseRoomConflictTest extends ExamTestCase
{
    private Period $first;   // ۸:۰۰ – ۸:۴۰

    private Period $third;   // ۹:۲۰ – ۱۰:۰۰

    private Room $room;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Setting::put('weekly_holidays', 'friday');
        $this->actingAs($this->principal)->post(route('timetable.setup.periods.defaults'), ['shift' => 'morning'])->assertSessionHasNoErrors();
        $this->first = Period::where('shift', 'morning')->where('sort_order', 1)->firstOrFail();
        $this->third = Period::where('shift', 'morning')->where('sort_order', 3)->firstOrFail();
        $this->room = Room::create(['name' => 'اتاق ۵', 'type' => 'classroom']);
        $this->course = Course::create([
            'name' => 'کورس انگلیسی', 'field' => 'انگلیسی', 'season' => CourseSeason::SchoolYear,
            'start_date' => '2026-04-01', 'end_date' => null, 'status' => CourseStatus::Active,
        ]);
    }

    private function group(array $data, ?Course $course = null)
    {
        return $this->actingAs($this->principal)->post(route('courses.list.groups.store', $course ?? $this->course), $data + [
            'name' => 'گروه '.random_int(1, 99999), 'shift' => 'morning', 'days' => ['saturday', 'monday'], 'start_time' => '08:00', 'end_time' => '09:00',
        ]);
    }

    private function cell(array $data, ?Period $period = null, string $day = 'saturday')
    {
        return $this->actingAs($this->principal)->post(route('timetable.sections.cell', $this->section), $data + [
            'day' => $day, 'period_id' => ($period ?? $this->first)->id, 'subject_id' => $this->math->id,
        ]);
    }

    public function test_course_room_blocks_school_lesson_in_same_room_and_time(): void
    {
        $this->group(['room_id' => $this->room->id])->assertSessionHasNoErrors();
        $group = CourseGroup::latest('id')->firstOrFail();
        $this->assertSame(['saturday', 'monday'], $group->days);
        $this->assertSame('08:00:00', $group->start_time);

        $this->cell(['room_id' => $this->room->id])->assertSessionHasErrors('room_id');
        $this->assertSame(0, TimetableEntry::count());

        // وقت دیگر (۹:۲۰، بعد از ختم کورس)، روز دیگر، یا اتاق دیگر آزاد است
        $this->cell(['room_id' => $this->room->id], $this->third)->assertSessionHasNoErrors();
        $this->cell(['room_id' => $this->room->id], $this->first, 'sunday')->assertSessionHasNoErrors();
        $this->assertSame(2, TimetableEntry::count());
    }

    public function test_course_teacher_blocks_school_lesson_at_same_time(): void
    {
        $staff = $this->teacher->staff_id;
        $this->group(['staff_id' => $staff])->assertSessionHasNoErrors();

        $this->cell(['staff_id' => $staff])->assertSessionHasErrors('staff_id');
        $this->cell(['staff_id' => $staff], $this->third)->assertSessionHasNoErrors();
    }

    public function test_school_lesson_blocks_course_group_in_same_room_or_teacher(): void
    {
        $staff = $this->teacher->staff_id;
        $this->cell(['room_id' => $this->room->id, 'staff_id' => $staff])->assertSessionHasNoErrors();

        $this->group(['room_id' => $this->room->id])->assertSessionHasErrors('room_id');
        $this->group(['staff_id' => $staff])->assertSessionHasErrors('staff_id');
        $this->assertSame(0, CourseGroup::count());

        // بعد از ختم ساعت اول (۸:۴۰) آزاد است
        $this->group(['room_id' => $this->room->id, 'staff_id' => $staff, 'start_time' => '08:40', 'end_time' => '09:20'])->assertSessionHasNoErrors();
    }

    public function test_two_course_groups_cannot_share_room_at_same_time(): void
    {
        $this->group(['room_id' => $this->room->id])->assertSessionHasNoErrors();
        $this->group(['room_id' => $this->room->id, 'days' => ['monday'], 'start_time' => '08:30', 'end_time' => '10:00'])->assertSessionHasErrors('room_id');
        $this->group(['room_id' => $this->room->id, 'days' => ['tuesday']])->assertSessionHasNoErrors();

        // ویرایش همان گروه با خودش تداخل ندارد
        $group = CourseGroup::orderBy('id')->firstOrFail();
        $this->actingAs($this->principal)->put(route('courses.list.groups.update', $group), [
            'name' => $group->name, 'shift' => 'morning', 'days' => ['saturday'], 'start_time' => '08:00', 'end_time' => '09:30', 'room_id' => $this->room->id, 'is_active' => 1,
        ])->assertSessionHasNoErrors();
    }

    public function test_winter_cancelled_and_inactive_courses_do_not_block(): void
    {
        $winter = Course::create([
            'name' => 'کورس زمستانی', 'field' => 'ریاضی', 'season' => CourseSeason::Winter,
            'start_date' => '2027-01-01', 'end_date' => '2027-02-28', 'status' => CourseStatus::Active,
        ]);
        $this->group(['room_id' => $this->room->id], $winter)->assertSessionHasNoErrors();
        $this->cell(['room_id' => $this->room->id])->assertSessionHasNoErrors();   // کورس در رخصتی، بیرون از سال تحصیلی

        $this->cell(['room_id' => $this->room->id, 'clear' => '1'])->assertSessionHasNoErrors();
        $this->group(['room_id' => $this->room->id, 'days' => ['saturday']])->assertSessionHasNoErrors();
        $this->cell(['room_id' => $this->room->id])->assertSessionHasErrors('room_id');

        $this->course->update(['status' => CourseStatus::Cancelled]);
        $this->cell(['room_id' => $this->room->id])->assertSessionHasNoErrors();
    }

    public function test_course_dates_or_status_change_is_checked_again(): void
    {
        $this->cell(['room_id' => $this->room->id])->assertSessionHasNoErrors();
        $planned = Course::create([
            'name' => 'کورس کامپیوتر', 'field' => 'کامپیوتر', 'season' => CourseSeason::SchoolYear,
            'start_date' => '2026-04-01', 'status' => CourseStatus::Cancelled,
        ]);
        $this->group(['room_id' => $this->room->id], $planned)->assertSessionHasNoErrors();   // لغوشده: بررسی نمی‌شود

        $this->actingAs($this->principal)->put(route('courses.list.update', $planned), [
            'name' => $planned->name, 'field' => $planned->field, 'season' => 'school_year', 'start_date' => '2026-04-01', 'status' => 'active',
        ])->assertSessionHasErrors('room_id');
        $this->assertSame(CourseStatus::Cancelled, $planned->fresh()->status);
    }

    public function test_time_fields_are_validated(): void
    {
        $this->group(['days' => [], 'start_time' => '08:00', 'end_time' => '09:00'])->assertSessionHasErrors('days');
        $this->group(['start_time' => '10:00', 'end_time' => '09:00'])->assertSessionHasErrors('end_time');
        $this->group(['days' => ['someday']])->assertSessionHasErrors('days.0');

        // بی روز و وقت (فقط یادداشت) مثل قبل پذیرفته می‌شود و چیزی را نمی‌بندد
        $this->actingAs($this->principal)->post(route('courses.list.groups.store', $this->course), [
            'name' => 'گروه بی وقت', 'shift' => 'morning', 'room_id' => $this->room->id, 'schedule' => 'بعد از امتحانات',
        ])->assertSessionHasNoErrors();
        $this->cell(['room_id' => $this->room->id])->assertSessionHasNoErrors();
    }

    public function test_room_and_teacher_weekly_pages_list_course_groups(): void
    {
        $this->group(['name' => 'سطح مبتدی', 'room_id' => $this->room->id, 'staff_id' => $this->teacher->staff_id])->assertSessionHasNoErrors();

        $this->actingAs($this->principal)->get(route('timetable.rooms.index', ['room' => $this->room->id]))
            ->assertOk()->assertSee(__('timetable.courses_title'))->assertSee('سطح مبتدی');
        $this->actingAs($this->principal)->get(route('timetable.teachers.index', ['staff' => $this->teacher->staff_id]))
            ->assertOk()->assertSee('سطح مبتدی')->assertSee('اتاق ۵');
        $this->actingAs($this->principal)->get(route('courses.list.show', $this->course))
            ->assertOk()->assertSee('شنبه، دوشنبه')->assertSee('اتاق ۵');
    }
}
