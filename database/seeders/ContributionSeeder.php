<?php

namespace Database\Seeders;

use App\Models\Contribution;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ContributionSeeder extends Seeder
{
    /**
     * CASFETA Student Fellowship Contributions
     */
    public function run(): void
    {
        $year = date('Y');
        $members = Member::where('member_number', 'like', 'CASFETA-' . $year . '-%')->get();

        if ($members->isEmpty()) {
            $this->command->warn('No members found! Please run MemberSeeder first.');
            return;
        }

        $contributionTypes = [
            'Zaka' => [5000, 10000, 15000, 20000, 25000],
            'Sadaka' => [2000, 3000, 5000, 7000, 10000],
            'Ahadi' => [10000, 20000, 30000, 50000],
            'Michango ya Seli' => [1000, 2000, 3000, 5000],
            'Michango ya Matukio' => [5000, 10000, 15000],
        ];

        $contributions = [];

        foreach ($members as $member) {
            // Each member makes 3-8 contributions over the past 12 months
            $numContributions = rand(3, 8);

            for ($i = 0; $i < $numContributions; $i++) {
                $type = array_rand($contributionTypes);
                $amounts = $contributionTypes[$type];
                $amount = $amounts[array_rand($amounts)];

                // Spread contributions over the past 12 months for better trend data
                $monthsAgo = rand(0, 11);
                $contributionDate = Carbon::now()->subMonths($monthsAgo);

                $contributions[] = [
                    'member_id' => $member->id,
                    'amount' => $amount,
                    'contribution_date' => $contributionDate->format('Y-m-d'),
                    'description' => $type . ' - ' . ['Taslimu', 'M-Pesa', 'Benki', 'Tigo Pesa'][rand(0, 3)],
                    'month_for' => $contributionDate->format('Y-m'),
                    'created_at' => $contributionDate->copy()->addHours(rand(1, 23))->addMinutes(rand(1, 59)),
                    'updated_at' => $contributionDate->copy()->addHours(rand(1, 23))->addMinutes(rand(1, 59)),
                ];
            }
        }

        // Insert in chunks
        foreach (array_chunk($contributions, 50) as $chunk) {
            Contribution::insert($chunk);
        }

        $this->command->info('CASFETA Contributions seeded successfully! Total: ' . count($contributions));
    }
}
