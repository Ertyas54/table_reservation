<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            RestaurantSeeder::class,
            RestaurantTableSeeder::class,
            TimeSlotSeeder::class,
        ]);

        $pushkin = \App\Models\Restaurant::where('name', 'Пушкин')->first();
        if ($pushkin) {
            $owner   = \App\Models\User::where('email', 'owner@example.com')->value('id');
            $manager = \App\Models\User::where('email', 'manager@example.com')->value('id');
            if ($owner)   $pushkin->users()->attach($owner,   ['role' => 'owner']);
            if ($manager) $pushkin->users()->attach($manager, ['role' => 'manager']);
        }

        $waiter = User::where('email', 'waiter@example.com')->first();
        $pushkin = Restaurant::where('name', 'Пушкин')->first();
        if ($waiter && $pushkin) {
            DB::table('waiter_halls')->insert([
                'user_id' => $waiter->id,
                'restaurant_id' => $pushkin->id,
                'hall' => 'Основной зал',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
