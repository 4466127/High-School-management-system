<?php

namespace App\Models;

use App\Enums\CourseStatus;
use App\Enums\ParticipantStatus;
use App\Enums\Shift;
use App\Support\Clock;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * گروه/صنف یک کورس: نوبت (قبل/بعد از ظهر)، معلم، روزها، وقت و اتاق. حاضری برای هر گروه گرفته می‌شود.
 * روزها/وقت/اتاق با تقسیم اوقات مکتب تداخل نمی‌کند (CourseScheduleService). schedule = یادداشت آزاد.
 */
#[Fillable(['course_id', 'name', 'shift', 'staff_id', 'days', 'start_time', 'end_time', 'room_id', 'schedule', 'is_active'])]
class CourseGroup extends Model
{
    protected function casts(): array
    {
        return [
            'shift' => Shift::class,
            'days' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id')->withTrashed();
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /** گروهی که وقت دارد و اتاق/معلم را می‌گیرد: فعال، روز و وقت معلوم، کورس پلان‌شده یا در جریان */
    public function scopeOccupying(Builder $query): void
    {
        $query->where('course_groups.is_active', true)
            ->whereNotNull('course_groups.start_time')->whereNotNull('course_groups.end_time')->whereNotNull('course_groups.days')
            ->whereHas('course', fn (Builder $q) => $q->whereIn('status', [CourseStatus::Planned, CourseStatus::Active]));
    }

    public function hasTime(): bool
    {
        return ! empty($this->days) && $this->start_time !== null && $this->end_time !== null;
    }

    /** «شنبه، دوشنبه · ۱:۰۰ – ۲:۳۰ · اتاق ۵» یا یادداشت قبلی */
    protected function scheduleLabel(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->hasTime()) {
                return (string) $this->schedule;
            }
            $days = collect($this->days)->map(fn ($d) => __('school.weekdays.'.$d))->join('، ');

            return collect([$days, Clock::range($this->start_time, $this->end_time), $this->room?->name, $this->schedule])->filter()->join(' · ');
        });
    }

    public function participants(): HasMany
    {
        return $this->hasMany(CourseParticipant::class);
    }

    public function activeParticipants(): HasMany
    {
        return $this->participants()->where('status', ParticipantStatus::Active);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(CourseSession::class);
    }

    /** «انگلیسی — گروه اول (قبل از ظهر)» */
    protected function label(): Attribute
    {
        return Attribute::get(fn () => $this->course->name.' — '.$this->name.' ('.$this->shift->label().')');
    }
}
