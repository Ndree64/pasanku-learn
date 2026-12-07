<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Profile;
use App\Models\Unit;
use App\Models\UnitUnlock;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InitialLearnerSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $email = 'learner@pasanku.test';

            $user = User::where('email', $email)->first();

            if (! $user) {
                $user = User::create([
                    'username' => null,
                    'email' => $email,
                    'password' => Hash::make('password123'),
                ]);
            }

            $profile = Profile::updateOrCreate(
                ['id' => $user->id],
                [
                    'full_name' => 'Pelajar Pasanku',
                    'role' => UserRole::Learner,
                    'is_active' => true,
                ]
            );

            $unitOne = Unit::where('order_number', 1)->first();
            if ($unitOne) {
                UnitUnlock::firstOrCreate(
                    [
                        'user_id' => $profile->id,
                        'unit_id' => $unitOne->id,
                    ],
                    ['unlocked_at' => now()]
                );
            }
        });
    }
}
