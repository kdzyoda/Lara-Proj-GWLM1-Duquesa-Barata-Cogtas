<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mainBranch = Organization::where('code', 'BR-MAIN')->firstOrFail();
        $ampBranch = Organization::where('code', 'BR-AMP')->firstOrFail();

        $users = [
            [
                'branch_id' => $mainBranch->id,
                'role' => 'admin',
                'name' => 'Khizha Duquesa',
                'email' => 'admin@paddlerscoffee.test',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                'branch_id' => $mainBranch->id,
                'role' => 'manager',
                'name' => 'Eleanore Barata',
                'email' => 'manager@paddlerscoffee.test',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                'branch_id' => $ampBranch->id,
                'role' => 'cashier',
                'name' => 'Demart Cogtas',
                'email' => 'cashier@paddlerscoffee.test',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
