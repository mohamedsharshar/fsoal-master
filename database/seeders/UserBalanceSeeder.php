<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserBalance;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserBalanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           $teacherParents = User::whereIn('role_id', [ 5])->get();

        foreach ($teacherParents as $user) {
            $balance = new UserBalance();
            $balance->user_id = $user->id; // Assuming this column exists
            $balance->type = $user->type;
            $balance->role_id = $user->role_id;
            $balance->balance_minutes = rand(100, 1000);
            $balance->status = 1;
            $balance->save();
        }
    }
}
