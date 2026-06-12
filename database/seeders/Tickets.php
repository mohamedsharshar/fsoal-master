<?php
namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class Tickets extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Ticket::create([
                'parent_id' => 0,
                'user_id' => rand(1, 10),
                'admin_id' => rand(1, 3),
                'other_user_id' => 0,

                'subject' => [
                    'en' => "Ticket #$i: Login Issue",
                    'ar' => "تذكرة رقم $i: مشكلة في تسجيل الدخول"
                ],

                'message' => [
                    'en' => "User reports a login problem on ticket #$i.",
                    'ar' => "المستخدم يبلغ عن مشكلة في تسجيل الدخول على التذكرة رقم $i."
                ],

                'reply' => [
                    'en' => "Your password has been reset. Please try again.",
                    'ar' => "تم إعادة تعيين كلمة المرور الخاصة بك. يرجى المحاولة مرة أخرى."
                ],

                'priority' => collect(['low', 'medium', 'high'])->random(),
                'status' => collect(['open', 'pending', 'resolved', 'closed'])->random(),

                'created_at' => now()->subDays(rand(0, 5)),
                'updated_at' => now(),
            ]);
        }
    }
}
