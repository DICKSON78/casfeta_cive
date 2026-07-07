<?php

namespace Database\Seeders;

use App\Models\Jumuiya;
use Illuminate\Database\Seeder;

class JumuiyaSeeder extends Seeder
{
    /**
     * CASFETA Student Fellowship Small Groups (Seli) - UDOM CIVE Blocks
     */
    public function run(): void
    {
        $jumuiyas = [
            // Seli 01 - Block 1A Ground Floor
            [
                'name' => 'Seli 01',
                'slug' => 'seli-01',
                'description' => 'Seli 01 - Block 1A Ground Floor - UDOM CIVE - Computer Science Department',
                'location' => 'Block 1A - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            // Seli 02 - Block 1B Ground Floor
            [
                'name' => 'Seli 02',
                'slug' => 'seli-02',
                'description' => 'Seli 02 - Block 1B Ground Floor - UDOM CIVE - Information Technology Department',
                'location' => 'Block 1B - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            
            // Seli 03 - Block 1A First Floor
            [
                'name' => 'Seli 03',
                'slug' => 'seli-03',
                'description' => 'Seli 03 - Block 1A First Floor - UDOM CIVE - Software Engineering Department',
                'location' => 'Block 1A - First Floor - UDOM CIVE',
                'is_active' => true,
            ],
            // Seli 04 - Block 1B First Floor
            [
                'name' => 'Seli 04',
                'slug' => 'seli-04',
                'description' => 'Seli 04 - Block 1B First Floor - UDOM CIVE - Computer Engineering Department',
                'location' => 'Block 1B - First Floor - UDOM CIVE',
                'is_active' => true,
            ],
            
            // Seli 05 - Block 1A Second Floor
            [
                'name' => 'Seli 05',
                'slug' => 'seli-05',
                'description' => 'Seli 05 - Block 1A Second Floor - UDOM CIVE - Information Systems Department',
                'location' => 'Block 1A - Second Floor - UDOM CIVE',
                'is_active' => true,
            ],
            // Seli 06 - Block 1B Second Floor
            [
                'name' => 'Seli 06',
                'slug' => 'seli-06',
                'description' => 'Seli 06 - Block 1B Second Floor - UDOM CIVE - Cybersecurity Department',
                'location' => 'Block 1B - Second Floor - UDOM CIVE',
                'is_active' => true,
            ],
            
            // Seli 07 - Block 1A Third Floor
            [
                'name' => 'Seli 07',
                'slug' => 'seli-07',
                'description' => 'Seli 07 - Block 1A Third Floor - UDOM CIVE - Data Science Department',
                'location' => 'Block 1A - Third Floor - UDOM CIVE',
                'is_active' => true,
            ],
            // Seli 08 - Block 1B Third Floor
            [
                'name' => 'Seli 08',
                'slug' => 'seli-08',
                'description' => 'Seli 08 - Block 1B Third Floor - UDOM CIVE - Artificial Intelligence Department',
                'location' => 'Block 1B - Third Floor - UDOM CIVE',
                'is_active' => true,
            ],
            
            // Seli 09 - Block 2A Ground Floor
            [
                'name' => 'Seli 09',
                'slug' => 'seli-09',
                'description' => 'Seli 09 - Block 2A Ground Floor - UDOM CIVE - Network Engineering Department',
                'location' => 'Block 2A - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            // Seli 10 - Block 2B Ground Floor
            [
                'name' => 'Seli 10',
                'slug' => 'seli-10',
                'description' => 'Seli 10 - Block 2B Ground Floor - UDOM CIVE - IT Support Department',
                'location' => 'Block 2B - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            
            // Seli 11 - Block 3A Ground Floor
            [
                'name' => 'Seli 11',
                'slug' => 'seli-11',
                'description' => 'Seli 11 - Block 3A Ground Floor - UDOM CIVE - IT Lab Block',
                'location' => 'Block 3A - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            // Seli 12 - Block 3B Ground Floor
            [
                'name' => 'Seli 12',
                'slug' => 'seli-12',
                'description' => 'Seli 12 - Block 3B Ground Floor - UDOM CIVE - Research Block',
                'location' => 'Block 3B - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            
            // Seli 13 - Block 4A Ground Floor
            [
                'name' => 'Seli 13',
                'slug' => 'seli-13',
                'description' => 'Seli 13 - Block 4A Ground Floor - UDOM CIVE - Library Block',
                'location' => 'Block 4A - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            // Seli 14 - Block 4B Ground Floor
            [
                'name' => 'Seli 14',
                'slug' => 'seli-14',
                'description' => 'Seli 14 - Block 4B Ground Floor - UDOM CIVE - Administration Block',
                'location' => 'Block 4B - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            
            // Seli 15 - Block 5A Ground Floor
            [
                'name' => 'Seli 15',
                'slug' => 'seli-15',
                'description' => 'Seli 15 - Block 5A Ground Floor - UDOM CIVE - Lecture Hall Block',
                'location' => 'Block 5A - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            // Seli 16 - Block 5B Ground Floor
            [
                'name' => 'Seli 16',
                'slug' => 'seli-16',
                'description' => 'Seli 16 - Block 5B Ground Floor - UDOM CIVE - Cafeteria Block',
                'location' => 'Block 5B - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            
            // Seli 17 - Block 6A Ground Floor
            [
                'name' => 'Seli 17',
                'slug' => 'seli-17',
                'description' => 'Seli 17 - Block 6A Ground Floor - UDOM CIVE - Student Services Block',
                'location' => 'Block 6A - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
            // Seli 18 - Block 6B Ground Floor
            [
                'name' => 'Seli 18',
                'slug' => 'seli-18',
                'description' => 'Seli 18 - Block 6B Ground Floor - UDOM CIVE - Sports Complex Block',
                'location' => 'Block 6B - Ground Floor - UDOM CIVE',
                'is_active' => true,
            ],
        ];

        foreach ($jumuiyas as $jumuiya) {
            Jumuiya::firstOrCreate(
                ['slug' => $jumuiya['slug']],
                $jumuiya
            );
        }

        $this->command->info('CASFETA Seli (Small Groups) seeded successfully! Total: ' . count($jumuiyas));
    }
}
