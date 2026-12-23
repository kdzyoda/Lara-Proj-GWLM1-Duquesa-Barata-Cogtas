<?php

namespace Database\Seeders;

use App\Models\Organization;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizations = [
            [
                'org_type' => 'branch',
                'code' => 'BR-MAIN',
                'name' => "Paddler's Coffee Hauz - CSU Main Campus",
            ],
            [
                'org_type' => 'branch',
                'code' => 'BR-AMP',
                'name' => "Paddler's Coffee Hauz - Ampayon",
            ],
            [
                'org_type' => 'supplier',
                'code' => 'SUP-BCR',
                'name' => 'Bukidnon Coffee Roasters',
            ],
            [
                'org_type' => 'supplier',
                'code' => 'SUP-CDS',
                'name' => 'Caraga Dairy & Syrup Supply',
            ],
        ];

        foreach ($organizations as $org) {
            Organization::updateOrCreate(
                ['code' => $org['code']],
                $org
            );
        }
    }
}
