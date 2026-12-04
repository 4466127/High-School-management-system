<?php

use App\Support\JalaliDate;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 2.3.0: کد کارمند (staff_no؛ سال تقرر + مسلسل، مثلاً ۴۰۵۰۱) و کد رسمی کارمند وزارت معارف (اختیاری).
 * کارکنان موجود (حذف‌شده‌ها هم) یک بار کد می‌گیرند: به ترتیب تاریخ تقرر؛ بی تاریخ ← سال ثبت در سیستم.
 * نمبر اساس دانش‌آموزان موجود عوض نمی‌شود (روی کارنامه، ترانسکریپت و مکاتیب چاپ شده است).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->string('staff_no', 30)->nullable()->unique()->after('id');      // کد کارمند در این مکتب
            $table->string('official_code', 50)->nullable()->after('staff_no');     // کد کارمند وزارت (اختیاری)
        });

        $serials = [];
        DB::table('staff')->whereNull('staff_no')
            ->orderByRaw('hire_date IS NULL')->orderBy('hire_date')->orderBy('id')
            ->get(['id', 'hire_date', 'created_at'])
            ->each(function ($row) use (&$serials) {
                $date = $row->hire_date ?? $row->created_at ?? now()->toDateString();
                $prefix = str_pad((string) (JalaliDate::fromGregorian(substr((string) $date, 0, 10))[0] % 1000), 3, '0', STR_PAD_LEFT);
                $serials[$prefix] = ($serials[$prefix] ?? 0) + 1;
                DB::table('staff')->where('id', $row->id)
                    ->update(['staff_no' => $prefix.str_pad((string) $serials[$prefix], 2, '0', STR_PAD_LEFT)]);
            });
    }

    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->dropUnique(['staff_no']);
            $table->dropColumn(['staff_no', 'official_code']);
        });
    }
};
