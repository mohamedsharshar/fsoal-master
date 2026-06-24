<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\UserDocument;
use App\Models\UserAddress;
use App\Models\UserLang;
use App\Models\BankAccount;
use App\Models\CreditCard;
use App\Models\CountryCity;
use App\Models\Curriculum;
use App\Models\Stage;
use App\Models\Subject;
use App\Models\Topic;
use App\Models\Skill;
use App\Models\TeacherSubjectPrice;
use App\Models\UserCurriculumSubject;
use App\Models\TeacherAvailability;
use App\Models\WeeklySchedule;
use App\Models\DailySlot;
use App\Models\TeacherGroup;
use App\Models\Enrollment;
use App\Models\WaitList;
use App\Models\ClassUnit;
use App\Models\ClassPackageUnit;
use App\Models\LessonPlan;
use App\Models\Lesson;
use App\Models\LessonNote;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use App\Models\QuizQuestion;
use App\Models\QuizAssignment;
use App\Models\QuizAttempt;
use App\Models\QuizAnswer;
use App\Models\QuestionGroup;
use App\Models\QuestionReport;
use App\Models\Chat;
use App\Models\Message;
use App\Models\Ticket;
use App\Models\Notification;
use App\Models\SubscriptionPlan;
use App\Models\UserPlan;
use App\Models\UserBalance;
use App\Models\Transaction;
use App\Models\Payout;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\ContactUs;
use App\Models\Banner;

class FullDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 1. Clear out tables that we will fully re-seed
        $tablesToTruncate = [
            'countries_cities', 'curriculums', 'topics', 'skills', 'teacher_skill',
            'user_curriculum_subjects', 'user_subjects', 'user_addresses', 'user_lang',
            'user_documents', 'user_details', 'user_balances', 'user_plans',
            'teacher_subject_prices', 'teacher_availabilities', 'weekly_schedules',
            'daily_slots', 'teacher_groups', 'enrollments', 'wait_lists', 'class_units',
            'class_package_units', 'lesson_plans', 'lessons', 'lesson_notes',
            'quizzes', 'quiz_questions', 'quiz_assignments', 'quiz_attempts',
            'quiz_answers', 'questions', 'options', 'question_groups', 'question_reports',
            'chats', 'chat_user', 'messages', 'message_user_status', 'contact_us',
            'faqs', 'banners', 'testimonials', 'tickets', 'notifications',
            'notification_users_statuses', 'maillists', 'payouts', 'product_price_history',
            'seniority_logs', 'seniority_subjects', 'setting_ms', 'verifications',
            'class_favorites', 'user_favorites'
        ];

        foreach ($tablesToTruncate as $table) {
            DB::table($table)->truncate();
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Create additional dummy Parents and Students (if they do not already exist)
        $password = Hash::make('password123');
        
        $parentEmails = [];
        for ($i = 1; $i <= 5; $i++) {
            $parentEmails[] = "parent{$i}@gmail.com";
        }
        
        $parents = [];
        foreach ($parentEmails as $index => $email) {
            $parent = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => "ولي أمر تجريبي " . ($index + 1),
                    'name_en' => "Demo Parent " . ($index + 1),
                    'password' => $password,
                    'role_id' => 5,
                    'type' => 'parent',
                    'gender' => ($index % 2 == 0) ? 'male' : 'female',
                    'status' => 'active',
                    'is_active' => 'Y',
                    'phone' => '05' . rand(10000000, 99999999),
                    'parent_id' => 0,
                    'email_verified_at' => now(),
                ]
            );
            $parents[] = $parent;
        }

        $students = [];
        for ($i = 1; $i <= 20; $i++) {
            $parent = $parents[$i % 5];
            $student = User::firstOrCreate(
                ['email' => "student{$i}@gmail.com"],
                [
                    'name' => "طالب تجريبي " . $i,
                    'name_en' => "Demo Student " . $i,
                    'password' => $password,
                    'role_id' => 4,
                    'type' => 'student',
                    'gender' => ($i % 2 == 0) ? 'male' : 'female',
                    'status' => 'active',
                    'is_active' => 'Y',
                    'phone' => '05' . rand(10000000, 99999999),
                    'parent_id' => $parent->id,
                    'email_verified_at' => now(),
                ]
            );
            $students[] = $student;
        }

        // Get all users in the system to set their details and balances
        $teachers = User::where('role_id', 3)->get();
        $allStudents = User::where('role_id', 4)->get();
        $allParents = User::where('role_id', 5)->get();
        $admins = User::whereIn('role_id', [1, 2])->get();

        // 3. User Details
        $allUsers = User::all();
        foreach ($allUsers as $u) {
            UserDetail::create([
                'user_id' => $u->id,
                'bio' => ['ar' => 'هذا النص تجريبي للسيرة الذاتية للمستخدم.', 'en' => 'This is a demo biography for the user.'],
                'notes' => ['ar' => 'ملاحظات تجريبية للمستخدم.', 'en' => 'Demo notes for the user.'],
                'address' => 'الرياض، المملكة العربية السعودية',
                'bank_name' => 'مصرف الراجحي',
                'card_bank_number' => 'SA' . rand(100000, 999999) . rand(100000, 999999),
                'iban' => 'SA' . rand(100000, 999999) . rand(100000, 999999) . rand(100000, 999999) . rand(100000, 999999),
            ]);
        }

        // 4. CountryCity Data (Location)
        $sa = CountryCity::create([
            'type' => 'country',
            'parent_id' => 0,
            'name' => 'المملكة العربية السعودية',
            'name_en' => 'Saudi Arabia',
            'nationality' => 'سعودي',
            'nationality_en' => 'Saudi',
            'currency_code' => 'SAR',
            'flag' => 'sa.png',
            'dail_code' => '966',
            'is_active' => true,
        ]);

        $eg = CountryCity::create([
            'type' => 'country',
            'parent_id' => 0,
            'name' => 'جمهورية مصر العربية',
            'name_en' => 'Egypt',
            'nationality' => 'مصري',
            'nationality_en' => 'Egyptian',
            'currency_code' => 'EGP',
            'flag' => 'eg.png',
            'dail_code' => '20',
            'is_active' => true,
        ]);

        $riyadh = CountryCity::create([
            'type' => 'city',
            'parent_id' => $sa->id,
            'name' => 'الرياض',
            'name_en' => 'Riyadh',
            'is_active' => true,
        ]);

        $cairo = CountryCity::create([
            'type' => 'city',
            'parent_id' => $eg->id,
            'name' => 'القاهرة',
            'name_en' => 'Cairo',
            'is_active' => true,
        ]);

        // Link users to countries
        foreach ($allUsers as $u) {
            $u->update([
                'country_id' => ($u->id % 2 == 0) ? $sa->id : $eg->id,
                'nationality_id' => ($u->id % 2 == 0) ? $sa->id : $eg->id,
            ]);
        }

        // 5. Curriculums
        $currSa = Curriculum::create([
            'name' => ['ar' => 'المنهج السعودي', 'en' => 'Saudi Curriculum'],
            'description' => ['ar' => 'منهج وزارة التعليم بالمملكة العربية السعودية', 'en' => 'Ministry of Education curriculum in Saudi Arabia'],
            'status' => 1,
        ]);

        $currEg = Curriculum::create([
            'name' => ['ar' => 'المنهج المصري', 'en' => 'Egyptian Curriculum'],
            'description' => ['ar' => 'منهج وزارة التربية والتعليم بجمهورية مصر العربية', 'en' => 'Ministry of Education curriculum in Egypt'],
            'status' => 1,
        ]);

        // 6. Stages
        $primary = Stage::firstOrCreate(
            ['name->en' => 'Primary Stage'],
            [
                'name' => ['ar' => 'المرحلة الابتدائية', 'en' => 'Primary Stage'],
                'description' => ['ar' => 'التعليم الابتدائي للأطفال', 'en' => 'Primary education stage'],
                'status' => 1,
            ]
        );

        $middle = Stage::firstOrCreate(
            ['name->en' => 'Middle Stage'],
            [
                'name' => ['ar' => 'المرحلة المتوسطة', 'en' => 'Middle Stage'],
                'description' => ['ar' => 'التعليم المتوسط للفتيان والفتيات', 'en' => 'Middle school stage'],
                'status' => 1,
            ]
        );

        $high = Stage::firstOrCreate(
            ['name->en' => 'High School Stage'],
            [
                'name' => ['ar' => 'المرحلة الثانوية', 'en' => 'High School Stage'],
                'description' => ['ar' => 'التعليم الثانوي المتقدم', 'en' => 'High school stage'],
                'status' => 1,
            ]
        );

        // 7. Subjects
        $math = Subject::firstOrCreate(
            ['name->en' => 'Mathematics'],
            [
                'name' => ['ar' => 'الرياضيات', 'en' => 'Mathematics'],
                'description' => ['ar' => 'دروس مادة الرياضيات المتقدمة', 'en' => 'Advanced Math lessons'],
                'status' => 1,
            ]
        );

        $physics = Subject::firstOrCreate(
            ['name->en' => 'Physics'],
            [
                'name' => ['ar' => 'الفيزياء', 'en' => 'Physics'],
                'description' => ['ar' => 'شرح منهج الفيزياء مع التجارب العملية', 'en' => 'Physics lessons and experiments'],
                'status' => 1,
            ]
        );

        $chemistry = Subject::firstOrCreate(
            ['name->en' => 'Chemistry'],
            [
                'name' => ['ar' => 'الكيمياء', 'en' => 'Chemistry'],
                'description' => ['ar' => 'تبسيط الكيمياء لجميع المراحل الدراسية', 'en' => 'Simplifying chemistry for all grades'],
                'status' => 1,
            ]
        );

        // 8. Topics
        $algebra = Topic::create([
            'category_id' => 1,
            'type' => 'math',
            'name' => 'الجبر والهندسة الفراغية',
            'description' => 'شرح الجبر والهندسة الفراغية للمرحلة الثانوية',
            'added_by' => 1,
        ]);

        $mechanics = Topic::create([
            'category_id' => 1,
            'type' => 'physics',
            'name' => 'الميكانيكا والديناميكا',
            'description' => 'شرح قوانين الحركة والميكانيكا الكلاسيكية',
            'added_by' => 1,
        ]);

        // 9. Skills
        $problemSolving = Skill::create([
            'parent_id' => null,
            'type' => 'academic',
            'type_en' => 'Academic',
            'name' => 'حل المشكلات',
            'name_en' => 'Problem Solving',
            'description' => 'القدرة على تحليل وحل المسائل العلمية والرياضية المعقدة',
            'description_en' => 'Ability to analyze and solve complex scientific and mathematical problems',
        ]);

        $creativeThinking = Skill::create([
            'parent_id' => null,
            'type' => 'academic',
            'type_en' => 'Academic',
            'name' => 'التفكير الإبداعي',
            'name_en' => 'Creative Thinking',
            'description' => 'مهارات التفكير النقدي وحل المشكلات بطرق إبداعية ورائعة',
            'description_en' => 'Critical thinking and creative problem-solving skills',
        ]);

        // Link Skills to Teachers
        foreach ($teachers as $t) {
            DB::table('teacher_skill')->insert([
                ['user_id' => $t->id, 'skill_id' => $problemSolving->id, 'created_at' => now(), 'updated_at' => now()],
                ['user_id' => $t->id, 'skill_id' => $creativeThinking->id, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // 10. User Addresses & Languages
        foreach ($allUsers as $u) {
            UserAddress::create([
                'user_id' => $u->id,
                'city' => ($u->id % 2 == 0) ? 'Riyadh' : 'Cairo',
                'country' => ($u->id % 2 == 0) ? 'Saudi Arabia' : 'Egypt',
                'address_line1' => ($u->id % 2 == 0) ? 'طريق الملك فهد، الرياض' : 'شارع جامعة الدول العربية، القاهرة',
                'postal_code' => '12345',
                'is_default' => true,
                'label' => 'home',
            ]);

            UserLang::create([
                'user_id' => $u->id,
                'country_id' => ($u->id % 2 == 0) ? $sa->id : $eg->id,
            ]);
        }

        // 11. BankAccounts and Credit Cards
        foreach ($teachers as $t) {
            BankAccount::create([
                'user_id' => $t->id,
                'name' => 'البنك الأهلي السعودي',
                'account_number' => '1234567890' . $t->id,
                'iban' => 'SA9310000000' . rand(10000, 99999) . rand(10000, 99999),
                'currency' => 'SAR',
                'account_owner' => $t->name,
            ]);
        }

        foreach ($allParents as $p) {
            CreditCard::create([
                'user_id' => $p->id,
                'card_holder_name' => $p->name_en ?? $p->name,
                'card_number_encrypted' => Hash::make('411122223333' . rand(1000, 9999)),
                'last_four' => rand(1000, 9999),
                'card_brand' => 'Visa',
                'expiry_month' => Hash::make('12'),
                'expiry_year' => Hash::make('2028'),
                'token' => 'tok_' . Str::random(16),
                'is_default' => true,
            ]);
        }

        // 12. Teacher Curriculum & Subject Link, and Pricing
        foreach ($teachers as $index => $t) {
            // Curriculums
            UserCurriculumSubject::create([
                'user_id' => $t->id,
                'curriculum_id' => $currSa->id,
                'stage_id' => $high->id,
                'lang_id' => 1,
            ]);

            UserCurriculumSubject::create([
                'user_id' => $t->id,
                'curriculum_id' => $currEg->id,
                'stage_id' => $middle->id,
                'lang_id' => 1,
            ]);

            // Subjects
            DB::table('user_subjects')->insert([
                ['user_id' => $t->id, 'subject_id' => $physics->id],
                ['user_id' => $t->id, 'subject_id' => $chemistry->id],
            ]);

            // Pricing
            TeacherSubjectPrice::create([
                'teacher_id' => $t->id,
                'subject_id' => $physics->id,
                'hourly_rate' => 50.00 + ($index * 10),
            ]);

            TeacherSubjectPrice::create([
                'teacher_id' => $t->id,
                'subject_id' => $chemistry->id,
                'hourly_rate' => 45.00 + ($index * 5),
            ]);
        }

        // 13. Teacher Availability & Weekly Schedule & Daily Slots
        foreach ($teachers as $t) {
            $availability = TeacherAvailability::create([
                'teacher_id' => $t->id,
                'starts_at' => now(),
                'ends_at' => now()->addMonths(3),
                'is_active' => true,
            ]);

            $days = ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday'];
            foreach ($days as $day) {
                $sched = WeeklySchedule::create([
                    'teacher_id' => $t->id,
                    'teacher_availability_id' => $availability->id,
                    'day_of_week' => $day,
                    'is_active' => true,
                ]);

                // Create daily slots
                DailySlot::create([
                    'teacher_id' => $t->id,
                    'teacher_availability_id' => $availability->id,
                    'weekly_schedule_id' => $sched->id,
                    'subject_id' => $physics->id,
                    'start_time' => Carbon::today()->setTime(16, 0, 0),
                    'end_time' => Carbon::today()->setTime(17, 0, 0),
                    'is_booked' => false,
                    'is_paid' => false,
                ]);

                DailySlot::create([
                    'teacher_id' => $t->id,
                    'teacher_availability_id' => $availability->id,
                    'weekly_schedule_id' => $sched->id,
                    'subject_id' => $chemistry->id,
                    'start_time' => Carbon::today()->setTime(18, 0, 0),
                    'end_time' => Carbon::today()->setTime(19, 0, 0),
                    'is_booked' => false,
                    'is_paid' => false,
                ]);
            }
        }

        // 14. Subscription Plans, User Plans & Balances
        // Ensure default subscription plans exist
        $bronze = SubscriptionPlan::firstOrCreate(['name->en' => 'Bronze Plan']);
        $silver = SubscriptionPlan::firstOrCreate(['name->en' => 'Silver Plan']);
        $gold = SubscriptionPlan::firstOrCreate(['name->en' => 'Gold Plan']);

        foreach ($allParents as $p) {
            $plan = ($p->id % 3 == 0) ? $gold : (($p->id % 2 == 0) ? $silver : $bronze);
            
            $userPlan = UserPlan::create([
                'user_id' => $p->id,
                'plan_id' => $plan->id,
                'amount' => $plan->price_per_month,
                'total_balance' => $plan->hours_included * 60,
                'amount_taken' => 0,
                'number_questions' => 15,
                'currency' => 'SAR',
            ]);

            UserBalance::create([
                'user_id' => $p->id,
                'type' => $p->type,
                'role_id' => $p->role_id,
                'balance_minutes' => $userPlan->total_balance,
                'balance_money' => 200.00,
                'payout_balance' => 0,
                'status' => 1,
            ]);
        }

        foreach ($teachers as $t) {
            UserBalance::create([
                'user_id' => $t->id,
                'type' => $t->type,
                'role_id' => $t->role_id,
                'balance_minutes' => 0,
                'payout_balance' => 1500.00,
                'pending_payout_balance' => 300.00,
                'status' => 1,
            ]);
        }

        // 15. Quizzes & Questions
        $quiz = Quiz::create([
            'title' => 'اختبار الفيزياء العام الأول',
            'type' => 'homework',
            'description' => 'اختبار تمهيدي لمراجعة القوانين الأساسية في علم الفيزياء والميكانيكا',
            'subject_id' => $physics->id,
            'duration' => 30,
            'total_marks' => 20,
            'status' => 1,
            'added_by' => $teachers->first()->id,
        ]);

        $q1 = Question::create([
            'subject_id' => $physics->id,
            'category_id' => 1,
            'topic_id' => $mechanics->id,
            'type' => 'mcq',
            'question_text' => 'ما هي وحدة قياس القوة في النظام الدولي للوحدات؟',
            'answer' => 'النيوتن',
            'difficulty' => 'easy',
            'added_by' => $teachers->first()->id,
        ]);

        Option::create(['question_id' => $q1->id, 'option_text' => 'النيوتن', 'is_correct' => true]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'الجول', 'is_correct' => false]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'الوات', 'is_correct' => false]);
        Option::create(['question_id' => $q1->id, 'option_text' => 'الباسكال', 'is_correct' => false]);

        $q2 = Question::create([
            'subject_id' => $physics->id,
            'category_id' => 1,
            'topic_id' => $mechanics->id,
            'type' => 'mcq',
            'question_text' => 'من هو واضع قوانين الحركة الكلاسيكية الثلاثة؟',
            'answer' => 'إسحاق نيوتن',
            'difficulty' => 'easy',
            'added_by' => $teachers->first()->id,
        ]);

        Option::create(['question_id' => $q2->id, 'option_text' => 'ألبرت أينشتاين', 'is_correct' => false]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'إسحاق نيوتن', 'is_correct' => true]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'جاليليو جاليلي', 'is_correct' => false]);
        Option::create(['question_id' => $q2->id, 'option_text' => 'نيكولا تسلا', 'is_correct' => false]);

        QuizQuestion::create(['quiz_id' => $quiz->id, 'question_id' => $q1->id]);
        QuizQuestion::create(['quiz_id' => $quiz->id, 'question_id' => $q2->id]);

        // 16. Lesson Plans
        $lessonPlan = LessonPlan::create([
            'title' => ['ar' => 'خطة درس قوانين الحركة لنيوتن', 'en' => 'Newtons Laws of Motion Lesson Plan'],
            'objectives' => ['ar' => 'فهم القانون الأول والثاني والثالث لنيوتن وتطبيقاتهم', 'en' => 'Understand Newtons 1st, 2nd and 3rd laws and their applications'],
            'assessment' => ['ar' => 'حل ورقة عمل واختبار قصير عبر المنصة', 'en' => 'Solving a worksheet and a short quiz via the platform'],
            'lesson_outline' => [
                ['duration' => 20, 'activity' => 'Explanation of Newton\'s Laws', 'description' => 'Theoretical explanation with real-life examples.'],
                ['duration' => 25, 'activity' => 'Solving Exercises', 'description' => 'Working on practice questions and interactive examples.']
            ],
            'notes' => ['ar' => 'ملاحظات المعلم حول الدرس', 'en' => 'Teacher notes regarding the lesson'],
            'teacher_id' => $teachers->first()->id,
            'subject_id' => $physics->id,
            'level_id' => $high->id,
            'duration' => 45,
            'status' => 'published',
            'is_shared' => true,
        ]);

        // 17. Classes / Courses (TeacherGroup model)
        $allGroups = [];
        foreach ($teachers as $t) {
            // A course/package
            $packageGroup = TeacherGroup::create([
                'title' => 'الفيزياء المتقدمة للمرحلة الثانوية - Advanced Physics for High School',
                'slug' => 'advanced-physics-high-school-' . $t->id,
                'banner_path' => 'banners/physics.jpg',
                'subject_id' => $physics->id,
                'grade_level_id' => $high->id,
                'language' => 'ar',
                'duration_minutes' => 60,
                'is_recurring' => true,
                'recurrence_pattern' => 'weekly',
                'short_description' => 'دورة مكثفة تغطي كامل منهج الفيزياء للصف الثالث الثانوي بشرح مبسط وتفاعلي.',
                'is_free' => false,
                'price_per_student' => 250.00,
                'currency' => 'SAR',
                'min_students' => 1,
                'max_students' => 15,
                'status' => 'published',
                'teacher_id' => $t->id,
                'curriculum_id' => $currSa->id,
                'type' => 'package',
                'start_date' => now()->toDateString(),
                'end_date' => now()->addMonths(1)->toDateString(),
                'published_at' => now(),
                'session_times' => json_encode([
                    ['day' => 'sat', 'start_time' => '16:00', 'end_time' => '17:00'],
                    ['day' => 'tue', 'start_time' => '16:00', 'end_time' => '17:00']
                ]),
                'class_notes' => json_encode([
                    'ar' => 'الرجاء إحضار الدفتر الخاص وحاسبة علمية.',
                    'en' => 'Please bring your notebook and a scientific calculator.'
                ])
            ]);

            $unit1 = ClassUnit::create([
                'class_id' => $packageGroup->id,
                'title' => 'الوحدة الأولى: الميكانيكا الكلاسيكية',
                'description' => 'شرح وتطبيقات قوانين الحركة لنيوتن وحل مسائل القوة والاحتكاك والمستوى المائل',
                'order' => 1,
            ]);

            // A group class (scheduled session)
            $classGroup = TeacherGroup::create([
                'title' => 'حصة مراجعة ليلة الامتحان في الكيمياء العضوية - Organic Chemistry Exam Review',
                'slug' => 'organic-chemistry-exam-review-' . $t->id,
                'banner_path' => 'banners/chemistry.jpg',
                'subject_id' => $chemistry->id,
                'grade_level_id' => $middle->id,
                'language' => 'ar',
                'duration_minutes' => 90,
                'short_description' => 'حصة واحدة مخصصة لمراجعة جميع تفاعلات الكيمياء العضوية وحل امتحانات سابقة.',
                'is_free' => false,
                'price_per_student' => 60.00,
                'currency' => 'SAR',
                'min_students' => 1,
                'max_students' => 10,
                'status' => 'published',
                'teacher_id' => $t->id,
                'curriculum_id' => $currEg->id,
                'type' => 'class',
                'class_start_time' => now()->addDays(2)->toDateTimeString(),
                'class_duration' => 90,
                'published_at' => now(),
            ]);

            $allGroups[] = $packageGroup;
            $allGroups[] = $classGroup;
        }

        // 18. Enrollments & WaitLists
        foreach ($allGroups as $group) {
            foreach ($students as $index => $student) {
                // Enroll only half the students in each group to vary it
                if ($index % 2 == 0) {
                    Enrollment::create([
                        'student_id' => $student->id,
                        'group_id' => $group->id,
                        'teacher_id' => $group->teacher_id,
                        'status' => 'confirmed',
                        'joined_at' => now(),
                        'confirmed_at' => now(),
                    ]);
                } else if ($group->type == 'class' && $index % 3 == 0) {
                    WaitList::create([
                        'student_id' => $student->id,
                        'group_id' => $group->id,
                        'joined_at' => now(),
                    ]);
                }
            }
        }

        // 19. Lessons (live, scheduled, ended)
        foreach ($teachers as $tIndex => $t) {
            // An ended lesson
            $endedLesson = Lesson::create([
                'student_id' => $students[($tIndex) % count($students)]->id,
                'teacher_id' => $t->id,
                'subject_id' => $physics->id,
                'meeting_id' => 'bbb-ended-' . $t->id . '-' . time(),
                'meeting_name' => 'درس الفيزياء المنتهي',
                'moderator_pw' => 'modpw123',
                'attendee_pw' => 'attpw123',
                'record' => true,
                'student_link' => '#',
                'teacher_link' => '#',
                'status' => 'ended',
                'start_time' => now()->subDays(2)->toDateTimeString(),
                'end_time' => now()->subDays(2)->addHours(1)->toDateTimeString(),
                'duration' => 60,
            ]);

            LessonNote::create([
                'lesson_id' => $endedLesson->id,
                'user_id' => $t->id,
                'note' => 'طالب مجتهد جداً ولديه استيعاب سريع للقوانين.',
            ]);

            // A scheduled lesson (upcoming)
            $upcomingLesson = Lesson::create([
                'student_id' => $students[($tIndex + 1) % count($students)]->id,
                'teacher_id' => $t->id,
                'subject_id' => $physics->id,
                'meeting_id' => 'bbb-sched-' . $t->id . '-' . time(),
                'meeting_name' => 'درس الفيزياء القادم',
                'moderator_pw' => 'modpw123',
                'attendee_pw' => 'attpw123',
                'record' => true,
                'student_link' => '#',
                'teacher_link' => '#',
                'status' => 'scheduled',
                'start_time' => now()->addDays(1)->toDateTimeString(),
                'end_time' => now()->addDays(1)->addHours(1)->toDateTimeString(),
                'duration' => 60,
            ]);

            // A live lesson (now)
            Lesson::create([
                'student_id' => $students[($tIndex + 2) % count($students)]->id,
                'teacher_id' => $t->id,
                'subject_id' => $physics->id,
                'meeting_id' => 'bbb-live-' . $t->id . '-' . time(),
                'meeting_name' => 'درس الفيزياء المباشر الآن',
                'moderator_pw' => 'modpw123',
                'attendee_pw' => 'attpw123',
                'record' => true,
                'student_link' => '#',
                'teacher_link' => '#',
                'status' => 'live',
                'start_time' => now()->toDateTimeString(),
                'end_time' => now()->addHours(1)->toDateTimeString(),
                'duration' => 60,
            ]);
        }

        // 20. Quiz Assignments & Attempts
        $assignment = QuizAssignment::create([
            'quiz_id' => $quiz->id,
            'student_id' => $students[0]->id,
            'status' => 2, // 2 = completed/submitted, 1 = assigned
            'start_time' => now()->subDay(),
            'end_time' => now()->subDay()->addMinutes(20),
            'notes' => 'الرجاء التركيز في حل الأسئلة الاستنتاجية',
        ]);

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $students[0]->id,
            'score' => 20,
            'status' => 'passed',
        ]);

        QuizAnswer::create([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $q1->id,
            'option_id' => 1, // نيوتن
            'marks_obtained' => 10.0,
        ]);

        QuizAnswer::create([
            'quiz_attempt_id' => $attempt->id,
            'question_id' => $q2->id,
            'option_id' => 6, // نيوتن
            'marks_obtained' => 10.0,
        ]);

        // 21. Chats & Messages
        $chat = Chat::create([
            'is_group' => false,
            'name' => 'محادثة تجريبية',
        ]);

        $chat->users()->attach([$students[0]->id, $teachers->first()->id]);

        $m1 = Message::create([
            'chat_id' => $chat->id,
            'sender_id' => $students[0]->id,
            'body' => 'السلام عليكم يا أستاذي، هل يمكنني الاستفسار عن الواجب الخاص بدرس الحركة؟',
        ]);

        $m2 = Message::create([
            'chat_id' => $chat->id,
            'sender_id' => $teachers->first()->id,
            'body' => 'وعليكم السلام يا بني، بالطبع، تفضل بسؤالك وسأجيبك فوراً.',
        ]);

        DB::table('message_user_status')->insert([
            ['message_id' => $m1->id, 'user_id' => $teachers->first()->id, 'status' => 'seen', 'read_at' => now()],
            ['message_id' => $m2->id, 'user_id' => $students[0]->id, 'status' => 'seen', 'read_at' => now()],
        ]);

        // 22. Feedbacks, UserRates, Testimonials
        foreach ($students as $index => $st) {
            \App\Models\Feedback::create([
                'from_user_id' => $st->id,
                'to_user_id' => $teachers->first()->id,
                'lesson_id' => $endedLesson->id,
                'rating' => 5,
                'comment' => 'شرح ممتاز وأسلوب رائع ومبسط جداً في التوصيل.',
            ]);

            \App\Models\UserRate::create([
                'user_id' => $st->id,
                'tutor_id' => $teachers->first()->id,
                'session_id' => $endedLesson->id,
                'rate' => 5,
                'comment' => ['ar' => 'توصيل متميز للمعلومات.', 'en' => 'Excellent delivery of information.'],
            ]);
        }

        Testimonial::create([
            'name' => ['ar' => 'محمد الحربي', 'en' => 'Mohamed Al-Harbi'],
            'position' => ['ar' => 'ولي أمر طالب', 'en' => 'Parent'],
            'description' => ['ar' => 'ساعدت هذه المنصة ابني في رفع درجاته في الفيزياء من مقبول إلى ممتاز بفضل الأساتذة الرائعين.', 'en' => 'This platform helped my son raise his grades in physics from pass to excellent.'],
            'rate' => 5,
        ]);

        // 23. Tickets (Support Tickets)
        for ($i = 1; $i <= 3; $i++) {
            Ticket::create([
                'parent_id' => 0,
                'user_id' => $students[$i]->id,
                'admin_id' => $admins->first() ? $admins->first()->id : 1,
                'subject' => [
                    'en' => "System Support Ticket #$i: Balance issue",
                    'ar' => "تذكرة دعم فني رقم $i: مشكلة الرصيد"
                ],
                'message' => [
                    'en' => "I subscribed to the Silver plan but my minutes did not increase.",
                    'ar' => "لقد اشتركت في الباقة الفضية ولكن رصيد الدقائق لم يتم تحديثه."
                ],
                'reply' => [
                    'en' => "The balance issue has been resolved. You should see it updated.",
                    'ar' => "تم حل المشكلة الفنية وتم شحن الرصيد بنجاح."
                ],
                'priority' => 'high',
                'status' => 'resolved',
            ]);
        }

        // 24. Transactions & Payouts
        foreach ($allParents as $p) {
            Transaction::create([
                'user_id' => $p->id,
                'from_user_id' => $p->id,
                'amount' => 200.00,
                'new_balance' => 200.00,
                'old_balance' => 0.00,
                'type' => Transaction::TYPE_RECHARGE_WALLET,
                'status' => Transaction::STATUS_COMPLETED,
                'payment_method' => 'credit_card',
                'description' => 'شحن المحفظة - Wallet Recharge',
            ]);
        }

        foreach ($teachers as $t) {
            Payout::create([
                'user_id' => $t->id,
                'amount' => 500.00,
                'payment_method' => 'bank_transfer',
                'service_fee' => 20.00,
                'net_amount' => 480.00,
                'status' => Payout::STATUS_COMPLETED,
                'payout_reference' => 'PAY-' . Str::random(10),
            ]);
        }

        // 25. Notifications & Statuses
        foreach ($allUsers as $u) {
            $notif = Notification::create([
                'title' => 'أهلاً بك في منصة فصول',
                'title_en' => 'Welcome to Fsoal Platform',
                'details' => 'لقد تم تفعيل حسابك بنجاح في المنصة التعليمية الكبرى.',
                'details_en' => 'Your account has been successfully activated on the educational platform.',
                'type' => 'system',
                'notifiable_type' => User::class,
                'notifiable_id' => $u->id,
                'data' => json_encode([]),
            ]);

            DB::table('notification_users_statuses')->insert([
                'notification_id' => $notif->id,
                'user_id' => $u->id,
                'status' => 'recieved',
                'read_at' => null,
            ]);
        }

        // 26. Maillist, Faq, ContactUs, Banner
        Faq::create([
            'question' => ['ar' => 'كيف يمكنني حجز حصة؟', 'en' => 'How can I book a session?'],
            'answer' => ['ar' => 'يمكنك اختيار المدرس والمادة ثم حجز موعد مناسب من جدول توافره.', 'en' => 'Choose a teacher and subject, then select a slot from their schedule.'],
            'status' => 1,
        ]);

        ContactUs::create([
            'name' => 'خالد عبد الله',
            'email' => 'khaled@gmail.com',
            'mobile' => '0501112223',
            'subject' => 'استفسار عن الشراكة للمدارس',
            'message' => 'مرحباً، نرغب في ربط منصتنا بالمدرسة بشكل متكامل.',
            'type' => 'inquiry',
            'admin_view' => 0,
        ]);

        Banner::create([
            'title' => ['ar' => 'خصم ٢٠٪ على باقة الذهب!', 'en' => '20% off Gold Plan!'],
            'description' => ['ar' => 'استمتع بأفضل الدروس والمدرسين المتميزين بأسعار لا تقبل المنافسة.', 'en' => 'Enjoy the best lessons and premium teachers at unbeatable prices.'],
            'btn_title' => ['ar' => 'اشترك الآن', 'en' => 'Subscribe Now'],
            'btn_link' => '#',
            'status' => 1,
        ]);

        echo "Full dummy data seeded successfully!\n";
    }
}
