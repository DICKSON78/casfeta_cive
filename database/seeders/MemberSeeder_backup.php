<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Jumuiya;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MemberSeeder extends Seeder
{
    /**
     * CASFETA Student Fellowship Members - UDOM CIVE Blocks
     * Creates student members with CASFETA-YYYY-NNNN format linked to users
     */
    public function run(): void
    {
        $year = date('Y');

        // Get Seli (Small Groups) for assignment - UDOM CIVE Blocks
        $seli01 = Jumuiya::where('slug', 'seli-01')->first();
        $seli02 = Jumuiya::where('slug', 'seli-02')->first();
        $seli03 = Jumuiya::where('slug', 'seli-03')->first();
        $seli04 = Jumuiya::where('slug', 'seli-04')->first();
        $seli05 = Jumuiya::where('slug', 'seli-05')->first();
        $seli06 = Jumuiya::where('slug', 'seli-06')->first();
        $seli07 = Jumuiya::where('slug', 'seli-07')->first();
        $seli08 = Jumuiya::where('slug', 'seli-08')->first();
        $seli09 = Jumuiya::where('slug', 'seli-09')->first();
        $seli10 = Jumuiya::where('slug', 'seli-10')->first();
        $seli11 = Jumuiya::where('slug', 'seli-11')->first();
        $seli12 = Jumuiya::where('slug', 'seli-12')->first();
        $seli13 = Jumuiya::where('slug', 'seli-13')->first();
        $seli14 = Jumuiya::where('slug', 'seli-14')->first();
        $seli15 = Jumuiya::where('slug', 'seli-15')->first();
        $seli16 = Jumuiya::where('slug', 'seli-16')->first();
        $seli17 = Jumuiya::where('slug', 'seli-17')->first();
        $seli18 = Jumuiya::where('slug', 'seli-18')->first();

        // Get users by their member number emails
        $getMemberUser = function($number) use ($year) {
            return User::where('email', 'CASFETA-' . $year . '-' . sprintf('%04d', $number) . '@casfeta.org')->first();
        };

        $members = [
            // Mwenyekiti (Chairperson) - CASFETA-2026-0001 - Seli 01
            [
                'member_number' => 'CASFETA-' . $year . '-0001',
                'first_name' => 'Daniel',
                'middle_name' => 'Joseph',
                'last_name' => 'Mwangi',
                'gender' => 'Mme',
                'phone' => '+255712345678',
                'email' => 'daniel.mwangi@email.com',
                'user_id' => $getMemberUser(1)?->id,
                'jumuiya_id' => $seli01?->id,
                'year_of_study' => 5,
                'course_program' => 'Computer Engineering',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2021/CE/001',
                'room_number' => 'Block 1A-01',
                'membership_year' => 2022,
                'ministry_groups' => json_encode(['Uongozi', 'Elimu']),
                'is_active' => true,
                'notes' => 'Mwenyekiti wa CASFETA - Seli 01',
                'created_at' => Carbon::now()->subMonths(11),
            ],
            // Katibu (Secretary) - CASFETA-2026-0002 - Seli 02
            [
                'member_number' => 'CASFETA-' . $year . '-0002',
                'first_name' => 'Grace',
                'middle_name' => 'Faith',
                'last_name' => 'Moshi',
                'gender' => 'Mke',
                'phone' => '+255713456789',
                'email' => 'grace.moshi@email.com',
                'user_id' => $getMemberUser(2)?->id,
                'jumuiya_id' => $seli02?->id,
                'year_of_study' => 4,
                'course_program' => 'Software Engineering',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2022/SE/002',
                'room_number' => 'Block 1A-03',
                'membership_year' => 2022,
                'ministry_groups' => json_encode(['Uongozi', 'Mada']),
                'is_active' => true,
                'notes' => 'Katibu wa CASFETA - Seli 02',
                'created_at' => Carbon::now()->subMonths(10),
            ],
            // Student 3 - CASFETA-2026-0003 - Seli 03
            [
                'member_number' => 'CASFETA-' . $year . '-0003',
                'first_name' => 'John',
                'middle_name' => 'Paul',
                'last_name' => 'Komba',
                'gender' => 'Mme',
                'phone' => '+255714567890',
                'email' => 'john.komba@email.com',
                'user_id' => $getMemberUser(3)?->id,
                'jumuiya_id' => $seli03?->id,
                'year_of_study' => 3,
                'course_program' => 'Information Technology',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2023/IT/003',
                'room_number' => 'Block 1B-01',
                'membership_year' => 2023,
                'ministry_groups' => json_encode(['Uinjilisti', 'Elimu']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 03',
                'created_at' => Carbon::now()->subMonths(9),
            ],
            // Student 4 - CASFETA-2026-0004 - Seli 04
            [
                'member_number' => 'CASFETA-' . $year . '-0004',
                'first_name' => 'Sarah',
                'middle_name' => 'Esther',
                'last_name' => 'Massawe',
                'gender' => 'Mke',
                'phone' => '+255715678901',
                'email' => 'sarah.massawe@email.com',
                'user_id' => $getMemberUser(4)?->id,
                'jumuiya_id' => $seli04?->id,
                'year_of_study' => 2,
                'course_program' => 'Cybersecurity',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2024/CS/004',
                'room_number' => 'Block 1B-02',
                'membership_year' => 2024,
                'ministry_groups' => json_encode(['Mada', 'Ushirika']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 04',
                'created_at' => Carbon::now()->subMonths(8),
            ],
            // Student 5 - CASFETA-2026-0005 - Seli 05
            [
                'member_number' => 'CASFETA-' . $year . '-0005',
                'first_name' => 'Michael',
                'middle_name' => 'David',
                'last_name' => 'Mwakyembe',
                'gender' => 'Mme',
                'phone' => '+255716789012',
                'email' => 'michael.mwakyembe@email.com',
                'user_id' => $getMemberUser(5)?->id,
                'jumuiya_id' => $seli05?->id,
                'year_of_study' => 1,
                'course_program' => 'Data Science',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2025/DS/005',
                'room_number' => 'Block 2A-01',
                'membership_year' => 2025,
                'ministry_groups' => json_encode(['Elimu', 'Mada']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 05',
                'created_at' => Carbon::now()->subMonths(7),
            ],
            // Student 6 - CASFETA-2026-0006 - Seli 06
            [
                'member_number' => 'CASFETA-' . $year . '-0006',
                'first_name' => 'Esther',
                'middle_name' => 'Ruth',
                'last_name' => 'Msuya',
                'gender' => 'Mke',
                'phone' => '+255717890123',
                'email' => 'esther.msuya@email.com',
                'user_id' => $getMemberUser(6)?->id,
                'jumuiya_id' => $seli06?->id,
                'year_of_study' => 3,
                'course_program' => 'Artificial Intelligence',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2023/AI/006',
                'room_number' => 'Block 2A-02',
                'membership_year' => 2023,
                'ministry_groups' => json_encode(['Uinjilisti', 'Mada']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 06',
                'created_at' => Carbon::now()->subMonths(6),
            ],
            // Student 7 - CASFETA-2026-0007 - Seli 07
            [
                'member_number' => 'CASFETA-' . $year . '-0007',
                'first_name' => 'Peter',
                'middle_name' => 'James',
                'last_name' => 'Kilave',
                'gender' => 'Mme',
                'phone' => '+255718901234',
                'email' => 'peter.kilave@email.com',
                'user_id' => $getMemberUser(7)?->id,
                'jumuiya_id' => $seli07?->id,
                'year_of_study' => 2,
                'course_program' => 'Network Engineering',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2024/NE/007',
                'room_number' => 'Block 2B-01',
                'membership_year' => 2024,
                'ministry_groups' => json_encode(['Uongozi', 'Elimu']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 07',
                'created_at' => Carbon::now()->subMonths(5),
            ],
            // Student 8 - CASFETA-2026-0008 - Seli 08
            [
                'member_number' => 'CASFETA-' . $year . '-0008',
                'first_name' => 'Rebecca',
                'middle_name' => 'Naomi',
                'last_name' => 'Lyatuu',
                'gender' => 'Mke',
                'phone' => '+255719012345',
                'email' => 'rebecca.lyatuu@email.com',
                'user_id' => $getMemberUser(8)?->id,
                'jumuiya_id' => $seli08?->id,
                'year_of_study' => 1,
                'course_program' => 'Computer Engineering',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2025/CE/008',
                'room_number' => 'Block 2B-02',
                'membership_year' => 2025,
                'ministry_groups' => json_encode(['Mada', 'Ushirika']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 08',
                'created_at' => Carbon::now()->subMonths(4),
            ],
            // Student 9 - CASFETA-2026-0009 - Seli 09
            [
                'member_number' => 'CASFETA-' . $year . '-0009',
                'first_name' => 'Samuel',
                'middle_name' => 'Abraham',
                'last_name' => 'Swai',
                'gender' => 'Mme',
                'phone' => '+255720123456',
                'email' => 'samuel.swai@email.com',
                'user_id' => $getMemberUser(9)?->id,
                'jumuiya_id' => $seli09?->id,
                'year_of_study' => 4,
                'course_program' => 'Software Engineering',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2022/SE/009',
                'room_number' => 'Block 3A-01',
                'membership_year' => 2022,
                'ministry_groups' => json_encode(['Elimu', 'Uongozi']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 09',
                'created_at' => Carbon::now()->subMonths(3),
            ],
            // Student 10 - CASFETA-2026-0010 - Seli 10
            [
                'member_number' => 'CASFETA-' . $year . '-0010',
                'first_name' => 'Joyce',
                'middle_name' => 'Miriam',
                'last_name' => 'Shirima',
                'gender' => 'Mke',
                'phone' => '+255721234567',
                'email' => 'joyce.shirima@email.com',
                'user_id' => $getMemberUser(10)?->id,
                'jumuiya_id' => $seli10?->id,
                'year_of_study' => 3,
                'course_program' => 'Information Technology',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2023/IT/010',
                'room_number' => 'Block 3A-02',
                'membership_year' => 2023,
                'ministry_groups' => json_encode(['Uinjilisti', 'Mada']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 10',
                'created_at' => Carbon::now()->subMonths(2),
            ],
            // Student 11 - CASFETA-2026-0011 - Seli 11
            [
                'member_number' => 'CASFETA-' . $year . '-0011',
                'first_name' => 'David',
                'middle_name' => 'Solomon',
                'last_name' => 'Lema',
                'gender' => 'Mme',
                'phone' => '+255722345678',
                'email' => 'david.lema@email.com',
                'user_id' => $getMemberUser(11)?->id,
                'jumuiya_id' => $seli11?->id,
                'year_of_study' => 2,
                'course_program' => 'Cybersecurity',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2024/CS/011',
                'room_number' => 'Block 3B-01',
                'membership_year' => 2024,
                'ministry_groups' => json_encode(['Mada', 'Ushirika']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 11',
                'created_at' => Carbon::now()->subMonths(1),
            ],
            // Student 12 - CASFETA-2026-0012 - Seli 12
            [
                'member_number' => 'CASFETA-' . $year . '-0012',
                'first_name' => 'Naomi',
                'middle_name' => 'Deborah',
                'last_name' => 'Mbogho',
                'gender' => 'Mke',
                'phone' => '+255723456789',
                'email' => 'naomi.mbogho@email.com',
                'user_id' => $getMemberUser(12)?->id,
                'jumuiya_id' => $seli12?->id,
                'year_of_study' => 1,
                'course_program' => 'Data Science',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2025/DS/012',
                'room_number' => 'Block 3B-02',
                'membership_year' => 2025,
                'ministry_groups' => json_encode(['Elimu', 'Mada']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 12',
                'created_at' => Carbon::now()->subDays(15),
            ],
            // Additional students for better data distribution
            // Student 13 - CASFETA-2026-0013 - Seli 13
            [
                'member_number' => 'CASFETA-' . $year . '-0013',
                'first_name' => 'Thomas',
                'middle_name' => 'Matthew',
                'last_name' => 'Ndunguru',
                'gender' => 'Mme',
                'phone' => '+255724567890',
                'email' => 'thomas.ndunguru@email.com',
                'user_id' => $getMemberUser(13)?->id,
                'jumuiya_id' => $seli13?->id,
                'year_of_study' => 5,
                'course_program' => 'Artificial Intelligence',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2021/AI/013',
                'room_number' => 'Block 4A-01',
                'membership_year' => 2021,
                'ministry_groups' => json_encode(['Uongozi', 'Elimu']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 13',
                'created_at' => Carbon::now()->subMonths(11),
            ],
            // Student 14 - CASFETA-2026-0014 - Seli 14
            [
                'member_number' => 'CASFETA-' . $year . '-0014',
                'first_name' => 'Rachel',
                'middle_name' => 'Hannah',
                'last_name' => 'Mwangi',
                'gender' => 'Mke',
                'phone' => '+255725678901',
                'email' => 'rachel.mwangi@email.com',
                'user_id' => $getMemberUser(14)?->id,
                'jumuiya_id' => $seli14?->id,
                'year_of_study' => 4,
                'course_program' => 'Network Engineering',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2022/NE/014',
                'room_number' => 'Block 4A-02',
                'membership_year' => 2022,
                'ministry_groups' => json_encode(['Uinjilisti', 'Mada']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 14',
                'created_at' => Carbon::now()->subMonths(10),
            ],
            // Student 15 - CASFETA-2026-0015 - Seli 15
            [
                'member_number' => 'CASFETA-' . $year . '-0015',
                'first_name' => 'Benjamin',
                'middle_name' => 'Isaac',
                'last_name' => 'Moshi',
                'gender' => 'Mme',
                'phone' => '+255726789012',
                'email' => 'benjamin.moshi@email.com',
                'user_id' => $getMemberUser(15)?->id,
                'jumuiya_id' => $seli15?->id,
                'year_of_study' => 3,
                'course_program' => 'Software Engineering',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2023/SE/015',
                'room_number' => 'Block 4B-01',
                'membership_year' => 2023,
                'ministry_groups' => json_encode(['Elimu', 'Uongozi']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 15',
                'created_at' => Carbon::now()->subMonths(9),
            ],
        ];
                'middle_name' => 'Didas',
                'last_name' => 'Mosamba',
                'gender' => 'Mme',
                'phone' => '+255712000001',
                'email' => 'daniel.mosamba@gmail.com',
                'user_id' => $getMemberUser(1)?->id,
                'jumuiya_id' => $seli01?->id,
                'year_of_study' => 4,
                'course_program' => 'Computer Science',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2022/IT/001',
                'room_number' => 'Block 1A-19',
                'membership_year' => 2023,
                'ministry_groups' => json_encode(['Uongozi', 'Elimu']),
                'is_active' => true,
                'notes' => 'Mwenyekiti wa CASFETA - Mwaka wa 4',
            ],
            // Katibu (Secretary) - CASFETA-2026-0002
            [
                'member_number' => 'CASFETA-' . $year . '-0002',
                'first_name' => 'Grace',
                'middle_name' => 'Neema',
                'last_name' => 'Kimaro',
                'gender' => 'Mke',
                'phone' => '+255754000001',
                'email' => 'grace.kimaro@gmail.com',
                'user_id' => $getMemberUser(2)?->id,
                'jumuiya_id' => $seli02?->id,
                'year_of_study' => 3,
                'course_program' => 'Information Technology',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2023/IT/002',
                'room_number' => 'Block 1B-19',
                'membership_year' => 2024,
                'ministry_groups' => json_encode(['Uongozi', 'Kwaya']),
                'is_active' => true,
                'notes' => 'Katibu wa CASFETA - Mwaka wa 3',
            ],
            // Student 3 - CASFETA-2026-0003 - Seli 01
            [
                'member_number' => 'CASFETA-' . $year . '-0003',
                'first_name' => 'John',
                'middle_name' => 'Peter',
                'last_name' => 'Mwangi',
                'gender' => 'Mme',
                'phone' => '+255712345678',
                'email' => 'john.mwangi@email.com',
                'user_id' => $getMemberUser(3)?->id,
                'jumuiya_id' => $seli01?->id,
                'year_of_study' => 2,
                'course_program' => 'Computer Science',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2024/CS/003',
                'room_number' => 'Block 1A-01',
                'membership_year' => 2025,
                'ministry_groups' => json_encode(['Elimu', 'Mada']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 01',
            ],
            // Student 4 - CASFETA-2026-0004 - Seli 02
            [
                'member_number' => 'CASFETA-' . $year . '-0004',
                'first_name' => 'Sarah',
                'middle_name' => 'Elizabeth',
                'last_name' => 'Moshi',
                'gender' => 'Mke',
                'phone' => '+255754321098',
                'email' => 'sarah.moshi@email.com',
                'user_id' => $getMemberUser(4)?->id,
                'jumuiya_id' => $seli02?->id,
                'year_of_study' => 3,
                'course_program' => 'Software Engineering',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2023/SE/004',
                'room_number' => 'Block 1B-01',
                'membership_year' => 2024,
                'ministry_groups' => json_encode(['Elimu', 'Mada']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 02',
            ],
            // Student 5 - CASFETA-2026-0005 - Seli 09
            [
                'member_number' => 'CASFETA-' . $year . '-0005',
                'first_name' => 'Emmanuel',
                'middle_name' => 'Joseph',
                'last_name' => 'Komba',
                'gender' => 'Mme',
                'phone' => '+255765432109',
                'email' => 'emmanuel.komba@email.com',
                'user_id' => $getMemberUser(5)?->id,
                'jumuiya_id' => $seli09?->id,
                'year_of_study' => 2,
                'course_program' => 'Data Science',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2024/DS/005',
                'room_number' => 'Block 2A-01',
                'membership_year' => 2025,
                'ministry_groups' => json_encode(['Elimu', 'Mada']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 09',
            ],
            // Student 6 - CASFETA-2026-0006 - Seli 10
            [
                'member_number' => 'CASFETA-' . $year . '-0006',
                'first_name' => 'Agnes',
                'middle_name' => 'Maria',
                'last_name' => 'Massawe',
                'gender' => 'Mke',
                'phone' => '+255713456789',
                'email' => 'agnes.massawe@email.com',
                'user_id' => $getMemberUser(6)?->id,
                'jumuiya_id' => $seli10?->id,
                'year_of_study' => 2,
                'course_program' => 'Artificial Intelligence',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2024/AI/006',
                'room_number' => 'Block 2B-01',
                'membership_year' => 2025,
                'ministry_groups' => json_encode(['Elimu', 'Mada']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 10',
            ],
            // Student 7 - CASFETA-2026-0007 - Seli 01
            [
                'member_number' => 'CASFETA-' . $year . '-0007',
                'first_name' => 'Joshua',
                'middle_name' => 'Samuel',
                'last_name' => 'Mwakyembe',
                'gender' => 'Mme',
                'phone' => '+255724567890',
                'email' => 'joshua.mwakyembe@email.com',
                'user_id' => $getMemberUser(7)?->id,
                'jumuiya_id' => $seli01?->id,
                'year_of_study' => 4,
                'course_program' => 'Network Engineering',
                'university' => 'UDOM CIVE',
                'registration_number' => 'UDOM2022/NE/007',
                'room_number' => 'Block 1A-02',
                'membership_year' => 2023,
                'ministry_groups' => json_encode(['Elimu', 'Uongozi']),
                'is_active' => true,
                'notes' => 'Mwanafunzi wa CASFETA - Seli 01',
            ],
        ];

        foreach ($members as $member) {
            Member::firstOrCreate(
                ['member_number' => $member['member_number']],
                $member
            );
        }

        // Assign leaders to seli
        if ($seli01) {
            $leader = Member::where('member_number', 'CASFETA-' . $year . '-0001')->first();
            if ($leader) {
                $seli01->update([
                    'leader_id' => $leader->id,
                    'leader_phone' => $leader->phone,
                ]);
            }
        }

        if ($seli02) {
            $leader = Member::where('member_number', 'CASFETA-' . $year . '-0002')->first();
            if ($leader) {
                $seli02->update([
                    'leader_id' => $leader->id,
                    'leader_phone' => $leader->phone,
                ]);
            }
        }

        $this->command->info('CASFETA Students seeded successfully! Jumla: ' . count($members));
    }
}
