<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Drop the old enum and create a new one with fellowship meeting types
            $table->dropColumn('meeting_type');
        });
        
        Schema::table('attendances', function (Blueprint $table) {
            // Create new enum with fellowship meeting types
            $table->enum('meeting_type', [
                // CASFETA Fellowship meeting types
                'praise_worship',
                'word', 
                'bible_study',
                'word_thursday',
                'testimony',
                'special',
                // Legacy church meeting types (for backward compatibility)
                'sunday_service',
                'midweek',
                'prayer',
                'cell_meeting'
            ])->after('meeting_date');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn('meeting_type');
        });
        
        Schema::table('attendances', function (Blueprint $table) {
            // Restore original enum
            $table->enum('meeting_type', ['sunday_service', 'midweek', 'prayer', 'cell_meeting', 'special'])->after('meeting_date');
        });
    }
};
