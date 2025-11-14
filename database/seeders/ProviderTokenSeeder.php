<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class ProviderTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Provider 1
        $provider1 = User::firstOrCreate(
            ['email' => 'provider1@app.local'],
            [
                'name' => 'Provider 1',
                'password' => bcrypt('secret123'), // not used directly
            ]
        );

        $token1 = $provider1->createToken('Provider 1 Token', ['provider1'])->plainTextToken;

        // Provider 2
        $provider2 = User::firstOrCreate(
            ['email' => 'provider2@app.local'],
            [
                'name' => 'Provider 2',
                'password' => bcrypt('secret123'),
            ]
        );

        $token2 = $provider2->createToken('Provider 2 Token', ['provider2'])->plainTextToken;

        // Display tokens for convenience
        $this->command->info("✅ Provider 1 Token: {$token1}");
        $this->command->info("✅ Provider 2 Token: {$token2}");
    }
}
