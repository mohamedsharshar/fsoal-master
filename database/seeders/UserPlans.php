<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\UserBalance;
use App\Models\UserPlan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserPlans extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $teacherParents = User::whereIn('role_id', [3, 5])->get();
        $subscriptionPlans = SubscriptionPlan::all();

        foreach ($teacherParents as $user) {
            // Pick a random plan for each teacher/parent
            $randomPlan = $subscriptionPlans->random();

           $b=  UserPlan::create([
                'user_id' => $user->id,
                'plan_id' => $randomPlan->id,
                'amount' => 0,
                'total_balance' =>$randomPlan->hours_included * 60, // minutes or credits
                'amount_taken' => 0,
                'number_questions' => 0,
                'currency' => 'USD',
            ]);



          $balance = UserBalance::where('user_id', $user->id)->first();
          if($balance){
            
            $balance->balance_minutes = $balance->balance_minutes + $b->total_balance;
            $balance->save();


          }else{

            UserBalance::create([
              'user_id' => $user->id,
              'type' => $user->type,
              'role_id' => $user->role_id,
              'balance_minutes' => $b->total_balance,
              'status' => 1,
            ]);        
                
          }






        }
    }
}
