<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(\Modules\Admin\Database\Seeders\AdminDatabaseSeeder::class);
        $this->call(DefaultUsersSeeder::class);
        $this->call(SubscriptionPlanSeeder::class);
        $this->call(SubjectSeeder::class);
        $this->call(StageSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(PlatformPostSeeder::class);
        $this->call(StaticPagesSeeder::class);
        // $this->call(TransactionSeeder::class);
        $this->call(ContentSeeder::class);
        $this->call(TeacherAvailabilitySeeder::class);
        $this->call(TeacherSeeder::class);
        $this->call(UserBalanceSeeder::class);
        $this->call(UserPlans::class);
        $this->call(Tickets::class);
        $this->call(FullDummyDataSeeder::class);


    }
} 