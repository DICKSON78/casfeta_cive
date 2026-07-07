<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * CASFETA Student Fellowship Users
     * Creates users with member number format (CASFETA-YYYY-NNNN) as email
     * Password is lastname in lowercase
     */
    public function run(): void
    {
        // Get roles
        $mwenyekitiRole = Role::where('slug', 'mchungaji')->first();
        $katibuRole = Role::where('slug', 'mhasibu')->first();
        $mwanafunziRole = Role::where('slug', 'mwanachama')->first();

        if (!$mwenyekitiRole) {
            $this->command->error('Mwenyekiti role not found! Please run RoleSeeder first.');
            return;
        }

        $year = date('Y');

        // Create Mwenyekiti (Chairperson) user
        // Member Number: CASFETA-2026-0001
        // Password: mosamba (last name lowercase)
        $adminUser = User::updateOrCreate(
            ['email' => 'CASFETA-2026-0001@casfeta.org'],
            [
                'name' => 'Daniel Didas Mosamba',
                'email' => 'CASFETA-2026-0001@casfeta.org',
                'password' => Hash::make('mosamba'),
                'role_id' => $mwenyekitiRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('');
        $this->command->info('Mwenyekiti (Chairperson) created:');
        $this->command->info('   Namba ya Uanachama: CASFETA-2026-0001');
        $this->command->info('   Nenosiri: mosamba');

        // Create Katibu (Secretary) user
        // Member Number: CASFETA-2026-0002
        // Password: kimaro (last name lowercase)
        if ($katibuRole) {
            $katibuUser = User::updateOrCreate(
                ['email' => 'CASFETA-2026-0002@casfeta.org'],
                [
                    'name' => 'Grace Neema Kimaro',
                    'email' => 'CASFETA-2026-0002@casfeta.org',
                    'password' => Hash::make('kimaro'),
                    'role_id' => $katibuRole->id,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
            $this->command->info('');
            $this->command->info('Katibu (Secretary) created:');
            $this->command->info('   Namba ya Uanachama: CASFETA-2026-0002');
            $this->command->info('   Nenosiri: kimaro');
        }

        // Create Mwanafunzi (Student Member) users
        // Member Numbers: CASFETA-2026-0003 to CASFETA-2026-0015
        $students = [
            ['name' => 'John Peter Mwangi', 'password' => 'mwangi'],
            ['name' => 'Sarah Elizabeth Moshi', 'password' => 'moshi'],
            ['name' => 'Emmanuel Joseph Komba', 'password' => 'komba'],
            ['name' => 'Agnes Maria Massawe', 'password' => 'massawe'],
            ['name' => 'Joshua Samuel Mwakyembe', 'password' => 'mwakyembe'],
            ['name' => 'Grace Neema Ndunguru', 'password' => 'ndunguru'],
            ['name' => 'Peter Daniel Msuya', 'password' => 'msuya'],
            ['name' => 'Joyce Ester Kilave', 'password' => 'kilave'],
            ['name' => 'Michael George Lyatuu', 'password' => 'lyatuu'],
            ['name' => 'Ruth Anna Swai', 'password' => 'swai'],
            ['name' => 'David Elias Shirima', 'password' => 'shirima'],
            ['name' => 'Esther Martha Lema', 'password' => 'lema'],
            ['name' => 'Daniel Francis Mbogho', 'password' => 'mbogho'],
        ];

        if ($mwanafunziRole) {
            $this->command->info('');
            $this->command->info('Wanafunzi (Students) created:');

            foreach ($students as $index => $student) {
                $memberNumber = sprintf('%04d', $index + 3); // Start from 0003
                User::updateOrCreate(
                    ['email' => 'CASFETA-2026-' . $memberNumber . '@casfeta.org'],
                    [
                        'name' => $student['name'],
                        'email' => 'CASFETA-2026-' . $memberNumber . '@casfeta.org',
                        'password' => Hash::make($student['password']),
                        'role_id' => $mwanafunziRole->id,
                        'is_active' => true,
                        'email_verified_at' => now(),
                    ]
                );
                $this->command->info('   CASFETA-2026-' . $memberNumber . ' / ' . $student['password']);
            }
        }

        $this->command->info('');
        $this->command->warn('MUHIMU: Tafadhali badilisha nenosiri baada ya kuingia mara ya kwanza!');
    }
}
