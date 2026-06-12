<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::pluck('id')->toArray();
        $types = [1, 2, 3, 4, 5]; // 1=اشتراك, 2=تعبئة المحفظة, 3=دفع جلسة, 4=استرداد, 5=دفع للمعلم
        $statuses = [0, 1, 2]; // 0=معلقة, 1=مكتملة, 2=فاشلة
        $methods = ['mada', 'visa', 'applepay', 'wallet'];
        $descriptions = [
            'تجديد الباقة الفضية',
            'تعبئة المحفظة',
            'دفع لجلسة رياضيات',
            'استرداد رصيد',
            'دفع لأحمد أ.',
            'تجديد الباقة الذهبية',
            'دفع لجلسة علوم',
            'دفع للمعلم محمد',
            'تعبئة محفظة',
            'دفع لجلسة لغة عربية',
        ];
        for ($i = 0; $i < 10; $i++) {
            Transaction::create([
                'from_user_id' => $users[$i % count($users)] ?? 1,
                'type' => $types[$i % count($types)],
                'amount' => rand(50, 500),
                'status' => $statuses[$i % count($statuses)],
                'payment_method' => $methods[$i % count($methods)],
                'description' => $descriptions[$i],
                'lesson_id' => null,
                'subscription_id' => null,
                'created_at' => Carbon::now()->subDays(rand(0, 30)),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
} 