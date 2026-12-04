<?php

namespace Database\Seeders;

use App\Models\Letter;
use App\Models\Staff;
use App\Models\Student;
use App\Services\ActivityLogger;
use App\Services\NumberingService;
use App\Support\Digits;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * فقط برای توسعه (2.3.0): داده‌ی نمونه را به شکل تازه‌ی نمبر می‌برد.
 * دانش‌آموزی که نمبر اساسش عدد کوتاه قدیمی است (مثل ۱۰۰۱، کمتر از ۶ رقم) ← سال شمولیت + مسلسل (۴۰۵۰۰۱)؛
 * کارمند بی کد ← سال تقرر + مسلسل (۴۰۵۰۱). اجرای دوباره امن: نمبر تازه دوباره عوض نمی‌شود.
 * در نصب واقعی مکتب اجرا نمی‌شود (نمبر داده‌شده روی کارنامه و مکاتیب چاپ شده است).
 */
class DemoNumberingSeeder extends Seeder
{
    public function run(NumberingService $numbers, ActivityLogger $logger): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('DemoNumberingSeeder must not run in production.');
        }

        [$students, $staff] = DB::transaction(function () use ($numbers, $logger) {
            $students = 0;
            Student::withTrashed()
                ->whereRaw("admission_no REGEXP '^[0-9]{1,5}$'")
                ->orderByRaw('admission_date IS NULL')->orderBy('admission_date')->orderBy('id')
                ->get()
                ->each(function (Student $student) use ($numbers, &$students) {
                    $old = $student->admission_no;
                    $student->forceFill(['admission_no' => $numbers->nextAdmissionNo($student->admission_date ?? $student->created_at)])->saveQuietly();
                    $this->replaceInLetters($student, $old);
                    $students++;
                });

            $staff = 0;
            Staff::withTrashed()->whereNull('staff_no')
                ->orderByRaw('hire_date IS NULL')->orderBy('hire_date')->orderBy('id')
                ->get()
                ->each(function (Staff $member) use ($numbers, &$staff) {
                    $member->forceFill(['staff_no' => $numbers->nextStaffNo($member->hire_date ?? $member->created_at)])->saveQuietly();
                    $staff++;
                });

            if ($students + $staff > 0) {
                $logger->log('demo.renumbered', null, 'Demo numbering', new: ['students' => $students, 'staff' => $staff]);
            }

            return [$students, $staff];
        });

        $this->command?->info("Demo numbering: {$students} students, {$staff} staff renumbered.");
    }

    /** متن مکاتیب نمونه‌ی همین دانش‌آموز: نمبر قدیمی (ارقام فارسی یا لاتین، نه بخشی از عدد دیگر) ← نمبر تازه */
    private function replaceInLetters(Student $student, string $old): void
    {
        Letter::where('student_id', $student->id)->get(['id', 'body'])->each(function (Letter $letter) use ($student, $old) {
            $body = (string) $letter->body;
            foreach ([[$old, $student->admission_no], [Digits::toPersian($old), Digits::toPersian($student->admission_no)]] as [$from, $to]) {
                $body = preg_replace('/(?<![0-9۰-۹])'.preg_quote($from, '/').'(?![0-9۰-۹])/u', $to, $body) ?? $body;
            }
            if ($body !== $letter->body) {
                $letter->forceFill(['body' => $body])->saveQuietly();
            }
        });
    }
}
