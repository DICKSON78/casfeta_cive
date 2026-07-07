<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds fields required for the CASFETA Service Report (Taarifa ya Ibada)
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Time tracking
            $table->time('prayer_start_time')->nullable()->after('description');
            $table->time('prayer_end_time')->nullable()->after('prayer_start_time');
            $table->time('service_start_time')->nullable()->after('prayer_end_time');
            $table->time('service_end_time')->nullable()->after('service_start_time');

            // Service details
            $table->string('praise_worship_leader')->nullable()->after('service_end_time');
            $table->string('service_minister')->nullable()->after('praise_worship_leader');
            $table->string('lesson_teacher')->nullable()->after('service_minister');
            $table->string('scripture_reference')->nullable()->after('lesson_teacher');

            // Visitors
            $table->integer('visitors_male')->default(0)->after('scripture_reference');
            $table->integer('visitors_female')->default(0)->after('visitors_male');

            // Salvation/New members
            $table->text('new_converts')->nullable()->after('visitors_female');

            // Finances
            $table->decimal('service_offering', 12, 2)->default(0)->after('new_converts');

            // Report preparer
            $table->string('prepared_by')->nullable()->after('service_offering');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'prayer_start_time',
                'prayer_end_time',
                'service_start_time',
                'service_end_time',
                'praise_worship_leader',
                'service_minister',
                'lesson_teacher',
                'scripture_reference',
                'visitors_male',
                'visitors_female',
                'new_converts',
                'service_offering',
                'prepared_by',
            ]);
        });
    }
};
