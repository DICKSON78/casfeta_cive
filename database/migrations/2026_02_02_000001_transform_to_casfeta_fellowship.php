<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Modify members table - remove church fields, add student fields
        Schema::table('members', function (Blueprint $table) {
            // Add student-specific fields
            $table->tinyInteger('year_of_study')->nullable()->after('email');
            $table->string('course_program')->nullable()->after('year_of_study');
            $table->string('university')->nullable()->after('course_program');
            $table->string('registration_number')->nullable()->after('university');
            $table->string('room_number')->nullable()->after('registration_number');
            $table->year('membership_year')->nullable()->after('room_number');
        });

        // Remove church-specific columns
        Schema::table('members', function (Blueprint $table) {
            $columns = [];
            $checkColumns = [
                'envelope_number', 'baptism_date', 'confirmation_date',
                'membership_date', 'marital_status', 'spouse_name', 'spouse_phone',
                'children_info', 'neighbor_name', 'neighbor_phone',
                'church_elder', 'pledge_number', 'special_group',
                'occupation', 'house_number', 'block_number'
            ];

            foreach ($checkColumns as $col) {
                if (Schema::hasColumn('members', $col)) {
                    $columns[] = $col;
                }
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });

        // 2. Create attendances table
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->date('meeting_date');
            $table->enum('meeting_type', ['sunday_service', 'midweek', 'prayer', 'cell_meeting', 'special']);
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 3. Create attendance_records table
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_id')->constrained()->onDelete('cascade');
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['present', 'absent', 'excused'])->default('present');
            $table->timestamps();

            $table->unique(['attendance_id', 'member_id']);
        });

        // 4. Drop unused tables
        Schema::dropIfExists('pledge_payments');
        Schema::dropIfExists('pledges');
        Schema::dropIfExists('pastoral_services');
        Schema::dropIfExists('requests');
        Schema::dropIfExists('incomes');
        Schema::dropIfExists('income_categories');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('expense_categories');

        // 5. Create simple contributions table
        Schema::create('contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 12, 2);
            $table->date('contribution_date');
            $table->string('month_for')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 6. Update roles
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('roles')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        DB::table('roles')->insert([
            [
                'name' => 'Mwenyekiti',
                'slug' => 'mwenyekiti',
                'description' => 'Chairman - Full admin access',
                'permissions' => json_encode(['*']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Katibu',
                'slug' => 'katibu',
                'description' => 'Secretary - Manage members, attendance, contributions',
                'permissions' => json_encode(['members', 'attendance', 'contributions', 'events', 'cells', 'reports']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mwanafunzi',
                'slug' => 'mwanafunzi',
                'description' => 'Member - Basic view access',
                'permissions' => json_encode(['view']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('contributions');
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('attendances');

        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn([
                'year_of_study', 'course_program', 'university',
                'registration_number', 'room_number', 'membership_year'
            ]);
        });
    }
};
