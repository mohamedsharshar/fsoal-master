<?php

namespace Database\Seeders;

use App\Models\Content;
use App\Models\User;
use App\Models\AiReport;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run()
    {
        // إنشاء مستخدم معلم للاختبار
        $teacher = User::first();

        // محتوى اختبار علم الأحياء
        $biologyQuiz = Content::create([
            'creator_id' => $teacher->id,
            'type' => Content::TYPE_QUIZ,
            'title' => 'اختبار علم الأحياء البشرية',
            'status' => Content::STATUS_UNDER_REVIEW,
            'content_data' => [
                'questions' => [
                    [
                        'id' => 1,
                        'text' => 'ما هي وظيفة القلب في جسم الإنسان؟',
                        'options' => ['ضخ الدم', 'هضم الطعام', 'تنقية الهواء', 'تخزين الغذاء'],
                        'correct_answer' => 0
                    ],
                    [
                        'id' => 2,
                        'text' => 'كم عدد حجرات القلب؟',
                        'options' => ['حجرتان', 'ثلاث حجرات', 'أربع حجرات', 'خمس حجرات'],
                        'correct_answer' => 2
                    ],
                    [
                        'id' => 3,
                        'text' => 'اشرح تركيب القلب مستعيناً بالصورة التالية',
                        'image' => 'heart_anatomy.jpg',
                        'type' => 'essay'
                    ]
                ]
            ]
        ]);

        // إنشاء تقرير الذكاء الاصطناعي للمحتوى
        AiReport::create([
            'content_id' => $biologyQuiz->id,
            'reason' => 'احتمالية وجود صورة تحتوي على عنف',
            'details' => 'تم اكتشاف صورة قد تحتوي على محتوى حساس',
            'confidence' => 0.3,
            'flagged_items' => json_encode([  // Use json_encode here
                'question_3' => [
                    'type' => 'image',
                    'item' => 'heart_anatomy.jpg',
                    'reason' => 'صورة حساسة'
                ]
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // محتوى منشور عادي
        $post = Content::create([
            'creator_id' => $teacher->id,
            'type' => Content::TYPE_POST,
            'title' => 'نصائح للمذاكرة الفعالة',
            'status' => Content::STATUS_UNDER_REVIEW,
            'content_data' => [
                'body' => 'إليكم أهم النصائح للمذاكرة الفعالة...',
                'tags' => ['نصائح تعليمية', 'مذاكرة', 'تعلم']
            ]
        ]);

        // تقرير الذكاء الاصطناعي للمنشور
        AiReport::create([
            'content_id' => $post->id,
            'reason' => 'احتمالية محتوى مكرر',
            'details' => 'تم اكتشاف تشابه كبير مع محتوى موجود',
            'confidence' => 0.6,
            'flagged_items' => json_encode([  // Use json_encode here
                'post_content' => [
                    'type' => 'text',
                    'item' => 'body',
                    'reason' => 'محتوى مكرر'
                ]
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}