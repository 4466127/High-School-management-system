<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * 2.2.0: وقت دقیق و اتاق گروه کورس تا با تقسیم اوقات مکتب تداخل نکند (CourseScheduleService).
 * days = روزهای هفته (json، مثل ["saturday","monday"])؛ start_time/end_time؛ room_id = اتاق تقسیم اوقات.
 * ستون schedule (متن آزاد قبلی) به‌عنوان یادداشت می‌ماند. فقط افزودنی؛ همه nullable.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('course_groups', 'room_id')) {
            return;
        }

        Schema::table('course_groups', function (Blueprint $table) {
            $table->json('days')->nullable()->after('staff_id');
            $table->time('start_time')->nullable()->after('days');
            $table->time('end_time')->nullable()->after('start_time');
            $table->foreignId('room_id')->nullable()->after('end_time')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('course_groups', function (Blueprint $table) {
            $table->dropConstrainedForeignId('room_id');
            $table->dropColumn(['days', 'start_time', 'end_time']);
        });
    }
};
