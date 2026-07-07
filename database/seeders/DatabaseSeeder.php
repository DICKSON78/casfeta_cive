<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * CASFETA Student Fellowship - Database Seeder
     */
    public function run(): void
    {
        $year = date('Y');

        // Run seeders in the correct order
        // 1. Roles must be seeded first (required for users)
        $this->call(RoleSeeder::class);

        // 2. Settings for fellowship configuration
        $this->call(SettingSeeder::class);

        // 3. Seli/Jumuiyas (required for members)
        $this->call(JumuiyaSeeder::class);

        // 4. Admin and student users (depends on roles)
        $this->call(AdminUserSeeder::class);

        // 5. Student members data (depends on users and seli)
        $this->call(MemberSeeder::class);

        // 6. Departments
        $this->call(DepartmentSeeder::class);

        // 7. Events data (depends on users)
        $this->call(EventSeeder::class);

        // 8. Contributions data (depends on members)
        $this->call(ContributionSeeder::class);

        // 9. Attendance data (depends on members, users)
        $this->call(AttendanceSeeder::class);

        // 10. Study Papers / Elimu data (depends on users)
        $this->call(StudyPaperSeeder::class);

        $this->command->info('');
        $this->command->info('=============================================');
        $this->command->info('   CASFETA Fellowship - Database Seeded!');
        $this->command->info('=============================================');
        $this->command->info('');
        $this->command->info('Taarifa za Kuingia (Login Credentials):');
        $this->command->info('----------------------------------------');
        $this->command->info('');
        $this->command->info('MWENYEKITI (Chairperson):');
        $this->command->info('   Namba ya Uanachama: CASFETA-2026-0001');
        $this->command->info('   Nenosiri: mosamba');
        $this->command->info('');
        $this->command->info('KATIBU (Secretary):');
        $this->command->info('   Namba ya Uanachama: CASFETA-2026-0002');
        $this->command->info('   Nenosiri: kimaro');
        $this->command->info('');
        $this->command->info('WANAFUNZI (Students):');
        $this->command->info('   CASFETA-' . $year . '-0003 / mwangi');
        $this->command->info('   CASFETA-' . $year . '-0004 / moshi');
        $this->command->info('   CASFETA-' . $year . '-0005 / komba');
        $this->command->info('   CASFETA-' . $year . '-0006 / massawe');
        $this->command->info('   CASFETA-' . $year . '-0007 / mwakyembe');
        $this->command->info('   CASFETA-' . $year . '-0008 / ndunguru');
        $this->command->info('   CASFETA-' . $year . '-0009 / msuya');
        $this->command->info('   CASFETA-' . $year . '-0010 / kilave');
        $this->command->info('   CASFETA-' . $year . '-0011 / lyatuu');
        $this->command->info('   CASFETA-' . $year . '-0012 / swai');
        $this->command->info('   CASFETA-' . $year . '-0013 / shirima');
        $this->command->info('   CASFETA-' . $year . '-0014 / lema');
        $this->command->info('   CASFETA-' . $year . '-0015 / mbogho');
        $this->command->info('');
        $this->command->warn('MUHIMU: Tafadhali badilisha nenosiri baada ya kuingia mara ya kwanza!');
        $this->command->info('');
        $this->command->info('Takwimu za Database:');
        $this->command->info('--------------------');
        $this->command->info('   15 Wanafunzi (Students)');
        $this->command->info('   5 Seli (Small Groups)');
        $this->command->info('   8 Idara (Departments)');
        $this->command->info('   Michango (Contributions)');
        $this->command->info('   Mahudhurio (Attendance Records)');
        $this->command->info('   11 Nyaraka za Masomo (Study Papers)');
        $this->command->info('   Matukio na Maombi (Events & Requests)');
        $this->command->info('');
    }
}
