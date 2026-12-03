<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\CourseGroup;
use App\Models\Period;
use App\Models\Room;
use App\Models\Staff;
use App\Models\TimetableEntry;
use App\Support\Clock;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * تداخل کورس‌های تقویتی با تقسیم اوقات مکتب (2.2.0).
 * گروه کورسی که فعال است، روز و وقت دارد و کورسش پلان‌شده یا در جریان است (CourseGroup::occupying) اتاق و معلمش را
 * در همان روزها و وقت می‌گیرد: نه درس مکتب و نه گروه کورس دیگری همان‌جا گذاشته می‌شود.
 * تداخل با تقسیم اوقات فقط وقتی بررسی می‌شود که مدت کورس با مدت سال تحصیلی هم‌پوشانی دارد (کورس زمستانی در رخصتی آزاد است).
 * دو وقت تداخل دارند اگر start1 < end2 و start2 < end1 (پایان یکی = شروع دیگری تداخل نیست).
 */
class CourseScheduleService
{
    /** گروه کورسی که این خانه‌ی تقسیم اوقات را می‌بندد (اتاق اول، بعد معلم) — برای TimetableService::saveCell */
    public function blockingGroup(AcademicYear $year, string $day, Period $period, ?int $staffId, ?int $roomId): ?array
    {
        if (! $staffId && ! $roomId) {
            return null;
        }

        $groups = CourseGroup::query()->occupying()->with(['course', 'room'])
            ->whereJsonContains('days', $day)
            ->where('start_time', '<', $period->end_time)->where('end_time', '>', $period->start_time)
            ->where(fn (Builder $q) => $q->when($roomId, fn ($q) => $q->orWhere('room_id', $roomId))->when($staffId, fn ($q) => $q->orWhere('staff_id', $staffId)))
            ->whereHas('course', fn (Builder $q) => $this->overlapsYear($q, $year))
            ->get();

        if ($roomId && ($g = $groups->firstWhere('room_id', $roomId))) {
            return ['field' => 'room_id', 'message' => __('timetable.room_course_busy', ['course' => $g->label, 'time' => Clock::range($g->start_time, $g->end_time)])];
        }
        if ($staffId && ($g = $groups->firstWhere('staff_id', $staffId))) {
            return ['field' => 'staff_id', 'message' => __('timetable.teacher_course_busy', ['course' => $g->label, 'time' => Clock::range($g->start_time, $g->end_time)])];
        }

        return null;
    }

    /**
     * پیش از ذخیره‌ی گروه کورس: اتاق و معلم در همان روزها و وقت نه در تقسیم اوقات مکتب گرفته شده باشد نه در گروه کورس دیگر.
     *
     * @throws ValidationException
     */
    public function ensureFree(CourseGroup $group, Course $course): void
    {
        if (! $group->is_active || ! $group->hasTime() || (! $group->room_id && ! $group->staff_id)
            || ! in_array($course->status, [CourseStatus::Planned, CourseStatus::Active], true)) {
            return;
        }

        foreach ($this->yearsFor($course) as $year) {
            $entry = TimetableEntry::query()->with(['section.gradeLevel', 'period'])
                ->where('academic_year_id', $year->id)->whereIn('day', $group->days)
                ->whereHas('period', fn (Builder $q) => $q->where('start_time', '<', $group->end_time)->where('end_time', '>', $group->start_time))
                ->where(fn (Builder $q) => $this->sameRoomOrTeacher($q, $group, 'timetable_entries'))
                ->get();
            $entry = ($group->room_id ? $entry->firstWhere('room_id', $group->room_id) : null) ?? $entry->first();
            if ($entry) {
                $byRoom = $group->room_id && $entry->room_id === $group->room_id;
                $where = __('school.weekdays.'.$entry->day).' — '.$entry->period->name.' ('.$entry->period->timeRange().')';
                throw ValidationException::withMessages([$byRoom ? 'room_id' : 'staff_id' => __($byRoom ? 'courses.room_school_busy' : 'courses.teacher_school_busy', [
                    'section' => $entry->section->label, 'when' => $where,
                ])]);
            }
        }

        $other = CourseGroup::query()->occupying()->with('course')
            ->when($group->exists, fn ($q) => $q->whereKeyNot($group->id))
            ->where(function (Builder $q) use ($group) {
                foreach ($group->days as $day) {
                    $q->orWhereJsonContains('days', $day);
                }
            })
            ->where('start_time', '<', $group->end_time)->where('end_time', '>', $group->start_time)
            ->where(fn (Builder $q) => $this->sameRoomOrTeacher($q, $group, 'course_groups'))
            ->whereHas('course', fn (Builder $q) => $q->where('start_date', '<=', $course->end_date ?? '9999-12-31')
                ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $course->start_date)))
            ->get();
        $other = ($group->room_id ? $other->firstWhere('room_id', $group->room_id) : null) ?? $other->first();
        if ($other) {
            $byRoom = $group->room_id && $other->room_id === $group->room_id;
            throw ValidationException::withMessages([$byRoom ? 'room_id' : 'staff_id' => __($byRoom ? 'courses.room_course_busy' : 'courses.teacher_course_busy', [
                'course' => $other->label, 'time' => Clock::range($other->start_time, $other->end_time),
            ])]);
        }
    }

    /** گروه‌های کورسی که این اتاق یا معلم را در سال تحصیلی می‌گیرند — برای جدول هفته‌ی اتاق و معلم */
    public function groupsUsing(Room|Staff $owner, AcademicYear $year): Collection
    {
        return CourseGroup::query()->occupying()->with(['course', 'room', 'teacher'])
            ->where($owner instanceof Room ? 'room_id' : 'staff_id', $owner->id)
            ->whereHas('course', fn (Builder $q) => $this->overlapsYear($q, $year))
            ->orderBy('start_time')->get();
    }

    /** سال‌های تحصیلی‌ای که مدت کورس با آن‌ها هم‌پوشانی دارد */
    private function yearsFor(Course $course): Collection
    {
        return AcademicYear::query()
            ->where('start_date', '<=', $course->end_date ?? '9999-12-31')
            ->where('end_date', '>=', $course->start_date)
            ->get();
    }

    private function overlapsYear(Builder $courseQuery, AcademicYear $year): void
    {
        $courseQuery->where('start_date', '<=', $year->end_date)
            ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $year->start_date));
    }

    private function sameRoomOrTeacher(Builder $q, CourseGroup $group, string $table): void
    {
        $q->when($group->room_id, fn ($q) => $q->orWhere($table.'.room_id', $group->room_id))
            ->when($group->staff_id, fn ($q) => $q->orWhere($table.'.staff_id', $group->staff_id));
    }
}
