<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SampleWalletDataSeeder extends Seeder
{
    /**
     * Seed demo users along with pending wallet transactions.
     */
    public function run(): void
    {
        $faker = fake();

        // Generate 50 demo users with predictable emails.
        for ($i = 1; $i <= 50; $i++) {
            $user = User::firstOrCreate(
                ['email' => sprintf('demo%02d@example.com', $i)],
                [
                    'name' => "Demo User {$i}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_admin' => false,
                ]
            );

            // Ensure exactly one pending deposit transaction exists for this user.
            $hasPendingDeposit = $user->wallet
                ->transactions()
                ->where('type', 'deposit')
                ->where('confirmed', false)
                ->exists();

            if ($hasPendingDeposit) {
                continue;
            }

            $user->depositFloat(
                $faker->randomFloat(2, 100, 500),
                [
                    'status' => 'pending',
                    'notes' => 'Sample pending deposit awaiting approval',
                    'reference' => strtoupper($faker->bothify('PD-####')),
                    'source' => $faker->randomElement(['bank_transfer', 'credit_card', 'crypto']),
                ],
                false
            );
        }
    }
}
