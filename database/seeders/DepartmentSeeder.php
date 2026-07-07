<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * CASFETA Student Fellowship Departments
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Uongozi',
                'slug' => 'uongozi',
                'description' => 'Idara ya Uongozi - Mwenyekiti, Makatibu, na wasimamizi wa fellowship',
                'is_active' => true,
            ],
            [
                'name' => 'Uinjilisti',
                'slug' => 'uinjilisti',
                'description' => 'Idara ya Uinjilisti - Kueneza Injili campasini na nje',
                'is_active' => true,
            ],
            [
                'name' => 'Kwaya',
                'slug' => 'kwaya',
                'description' => 'Idara ya Kwaya - Uimbaji na kumsifu Mungu kwa nyimbo',
                'is_active' => true,
            ],
            [
                'name' => 'Maombi',
                'slug' => 'maombi',
                'description' => 'Idara ya Maombi - Kuomba na kuombea wanafunzi wenzetu',
                'is_active' => true,
            ],
            [
                'name' => 'Elimu',
                'slug' => 'elimu',
                'description' => 'Idara ya Elimu - Mafunzo ya Biblia na usaidizi wa masomo',
                'is_active' => true,
            ],
            [
                'name' => 'Usher',
                'slug' => 'usher',
                'description' => 'Idara ya Usher - Kupokea wageni na kusimamia utaratibu',
                'is_active' => true,
            ],
            [
                'name' => 'Media',
                'slug' => 'media',
                'description' => 'Idara ya Media - Picha, video, na mawasiliano ya kidijitali',
                'is_active' => true,
            ],
            [
                'name' => 'Ustawi',
                'slug' => 'ustawi',
                'description' => 'Idara ya Ustawi - Kusaidia wanafunzi wenye changamoto mbalimbali',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $departmentData) {
            Department::updateOrCreate(
                ['slug' => $departmentData['slug']],
                $departmentData
            );
        }

        $this->command->info('CASFETA Departments seeded successfully! Total: ' . count($departments));
    }
}
