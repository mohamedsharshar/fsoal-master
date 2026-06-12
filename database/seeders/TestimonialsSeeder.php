<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialsSeeder extends Seeder
{
 public function run(): void
    {
        $testimonials = [
            [
                'name' => json_encode(['ar' => 'مازن السعيد']),
                'position' => json_encode(['ar' => 'طالب في الصف الثالث الثانوي']),
                'description' => json_encode(['ar' => 'الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!']),
                'rate' => 4.5,
           
            ],
            [
                'name' => json_encode(['ar' => 'مراد بوطيب']),
                'position' => json_encode(['ar' => 'طالب في الصف الثالث الثانوي']),
                'description' => json_encode(['ar' => 'الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!']),
                'rate' => 4.5,
              
            ],
            [
                'name' => json_encode(['ar' => 'سالم موسي']),
                'position' => json_encode(['ar' => 'طالب في الصف الثالث الثانوي']),
                'description' => json_encode(['ar' => 'الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!']),
                'rate' => 4.5,
             
            ],
            [
                'name' => json_encode(['ar' => 'عبدالمجيد عبدالله']),
                'position' => json_encode(['ar' => 'طالب في الصف الثالث الثانوي']),
                'description' => json_encode(['ar' => 'الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!']),
                'rate' => 4.5,
           
            ],
            [
                'name' => json_encode(['ar' => 'انس حسان']),
                'position' => json_encode(['ar' => 'طالب في الصف الثالث الثانوي']),
                'description' => json_encode(['ar' => 'الأستاذ عبدالعزيز كان رائع جدًا! شرح الدروس بطريقة مبسطة وساعدني أفهم الرياضيات لأول مرة بدون تعقيد. كنت دائمًا أكره المادة، لكن الحصص معه كانت ممتعة وخلتني أتحسن في درجاتي بسرعة!']),
                'rate' => 4.5,
                
            ],
        ];

        DB::table('testimonials')->insert($testimonials);
    }
}
