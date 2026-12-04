<?php

namespace App\Services;

use App\Models\AcademicYear;
use App\Models\Setting;
use App\Support\JalaliDate;
use App\Support\SchoolNumber;
use Carbon\CarbonImmutable;
use DateTimeInterface;
use Illuminate\Support\Facades\DB;

/**
 * نمبر اساس خودکار دانش‌آموز و کد خودکار کارمند (2.3.0). شکل در `SchoolNumber`، تنظیم `number_format`.
 * پرونده‌های حذف‌شده هم حساب می‌شوند تا نمبر هرگز دوباره داده نشود. نمبر داده‌شده عوض نمی‌شود.
 */
class NumberingService
{
    public function format(): string
    {
        return SchoolNumber::format(Setting::get('number_format'));
    }

    /**
     * سال شمولیت: سال تحصیلی‌ای که تاریخ شمولیت در آن است (سال شروع آن، برای مکاتب گرمسیر هم درست)؛
     * اگر سالی ثبت نیست، سال شمسی خود تاریخ. بی تاریخ = امروز.
     */
    public function admissionYear(DateTimeInterface|string|null $date = null): int
    {
        $date = $this->date($date);
        $year = AcademicYear::query()
            ->whereDate('start_date', '<=', $date->toDateString())
            ->whereDate('end_date', '>=', $date->toDateString())
            ->orderByDesc('start_date')
            ->value('start_date');

        return JalaliDate::fromGregorian($year ?? $date)[0];
    }

    /** سال تقرر: سال شمسی تاریخ تقرر؛ بی تاریخ = امروز */
    public function hireYear(DateTimeInterface|string|null $date = null): int
    {
        return JalaliDate::fromGregorian($this->date($date))[0];
    }

    /** نمبر اساس بعدی (در transaction صدا شود تا قفل بماند) */
    public function nextAdmissionNo(DateTimeInterface|string|null $admissionDate = null): string
    {
        if ($this->format() === SchoolNumber::SERIAL) {
            return SchoolNumber::nextSerial($this->maxNumeric('students', 'admission_no'));
        }

        return $this->nextYearly('students', 'admission_no', SchoolNumber::yearPrefix($this->admissionYear($admissionDate)), SchoolNumber::STUDENT_WIDTH);
    }

    /** کد کارمند بعدی */
    public function nextStaffNo(DateTimeInterface|string|null $hireDate = null): string
    {
        if ($this->format() === SchoolNumber::SERIAL) {
            return SchoolNumber::nextSerial($this->maxNumeric('staff', 'staff_no'));
        }

        return $this->nextYearly('staff', 'staff_no', SchoolNumber::yearPrefix($this->hireYear($hireDate)), SchoolNumber::STAFF_WIDTH);
    }

    private function nextYearly(string $table, string $column, string $prefix, int $width): string
    {
        $existing = DB::table($table)
            ->whereRaw("{$column} REGEXP ?", [SchoolNumber::pattern($prefix, $width)])
            ->lockForUpdate()
            ->pluck($column);

        return SchoolNumber::next($existing, $prefix, $width);
    }

    private function maxNumeric(string $table, string $column): ?int
    {
        $max = DB::table($table)
            ->whereRaw("{$column} REGEXP '^[0-9]+$'")
            ->lockForUpdate()
            ->max(DB::raw("CAST({$column} AS UNSIGNED)"));

        return $max === null ? null : (int) $max;
    }

    private function date(DateTimeInterface|string|null $date): CarbonImmutable
    {
        if ($date === null || $date === '') {
            return AttendanceService::today();
        }

        return CarbonImmutable::parse($date instanceof DateTimeInterface ? $date->format('Y-m-d') : $date, JalaliDate::TIMEZONE)->startOfDay();
    }
}
