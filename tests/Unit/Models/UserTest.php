<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\UserBalance;
use App\Models\UserDetail;
use App\Models\UserDocument;
use App\Models\Enrollment;
use App\Models\TeacherGroup;
use App\Models\Feedback;
use App\Models\UserRate;
use App\Models\UserPlan;
use App\Models\BankAccount;
use App\Models\CreditCard;
use App\Models\TeacherAvailability;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_be_created_with_factory(): void
    {
        $user = User::factory()->create();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $user->email,
        ]);
    }

    public function test_user_has_role_constants(): void
    {
        $this->assertEquals(1, User::SUPER_ADMIN);
        $this->assertEquals(2, User::ADMIN);
        $this->assertEquals(3, User::TEACHER);
        $this->assertEquals(4, User::STUDENT);
        $this->assertEquals(5, User::PARENT);
    }

    public function test_super_admin_factory_state(): void
    {
        $user = User::factory()->superAdmin()->create();
        $this->assertEquals(User::SUPER_ADMIN, $user->role_id);
    }

    public function test_admin_factory_state(): void
    {
        $user = User::factory()->admin()->create();
        $this->assertEquals(User::ADMIN, $user->role_id);
    }

    public function test_teacher_factory_state(): void
    {
        $user = User::factory()->teacher()->create();
        $this->assertEquals(User::TEACHER, $user->role_id);
    }

    public function test_student_factory_state(): void
    {
        $user = User::factory()->student()->create();
        $this->assertEquals(User::STUDENT, $user->role_id);
    }

    public function test_parent_factory_state(): void
    {
        $user = User::factory()->parentUser()->create();
        $this->assertEquals(User::PARENT, $user->role_id);
    }

    public function test_full_name_method(): void
    {
        $user = User::factory()->create([
            'name' => 'John',
            'lname' => 'Doe',
        ]);

        $this->assertEquals('John Doe', $user->fullName());
    }

    public function test_is_super_admin_with_role_id(): void
    {
        $user = User::factory()->superAdmin()->create();
        $this->assertTrue($user->isSuperAdmin());
    }

    public function test_is_not_super_admin(): void
    {
        $user = User::factory()->student()->create();
        $this->assertFalse($user->isSuperAdmin());
    }

    public function test_can_access_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();
        $panel = $this->createMockPanel('admin');
        $this->assertTrue($admin->canAccessPanel($panel));
    }

    public function test_teacher_cannot_access_admin_panel(): void
    {
        $teacher = User::factory()->teacher()->create();
        $panel = $this->createMockPanel('admin');
        $this->assertFalse($teacher->canAccessPanel($panel));
    }

    public function test_teacher_can_access_teacher_panel(): void
    {
        $teacher = User::factory()->teacher()->create();
        $panel = $this->createMockPanel('teacher');
        $this->assertTrue($teacher->canAccessPanel($panel));
    }

    public function test_student_can_access_student_panel(): void
    {
        $student = User::factory()->student()->create();
        $panel = $this->createMockPanel('student');
        $this->assertTrue($student->canAccessPanel($panel));
    }

    public function test_student_cannot_access_teacher_panel(): void
    {
        $student = User::factory()->student()->create();
        $panel = $this->createMockPanel('teacher');
        $this->assertFalse($student->canAccessPanel($panel));
    }

    public function test_unknown_panel_returns_false(): void
    {
        $user = User::factory()->create();
        $panel = $this->createMockPanel('unknown');
        $this->assertFalse($user->canAccessPanel($panel));
    }

    public function test_user_has_details_relationship(): void
    {
        $user = User::factory()->create();
        $this->assertNull($user->details);
    }

    public function test_user_has_balance_relationship(): void
    {
        $user = User::factory()->create();
        $this->assertNull($user->balance);
    }

    public function test_user_has_documents_relationship(): void
    {
        $user = User::factory()->create();
        $this->assertCount(0, $user->documents);
    }

    public function test_user_has_plans_relationship(): void
    {
        $user = User::factory()->create();
        $this->assertCount(0, $user->plans);
    }

    public function test_user_has_enrollments_relationship(): void
    {
        $user = User::factory()->student()->create();
        $this->assertCount(0, $user->enrollments);
    }

    public function test_user_has_children_relationship(): void
    {
        $parent = User::factory()->parentUser()->create();
        $child = User::factory()->student()->create(['parent_id' => $parent->id]);

        $this->assertCount(1, $parent->children);
        $this->assertEquals($child->id, $parent->children->first()->id);
    }

    public function test_user_has_parent_relationship(): void
    {
        $parent = User::factory()->parentUser()->create();
        $child = User::factory()->student()->create(['parent_id' => $parent->id]);

        $this->assertEquals($parent->id, $child->parent->id);
    }

    public function test_user_has_bank_accounts_relationship(): void
    {
        $user = User::factory()->create();
        $this->assertCount(0, $user->bank_accounts);
    }

    public function test_user_has_credit_cards_relationship(): void
    {
        $user = User::factory()->create();
        $this->assertCount(0, $user->credit_cards);
    }

    public function test_user_has_classes_as_teacher_relationship(): void
    {
        $teacher = User::factory()->teacher()->create();
        $this->assertCount(0, $teacher->classesAsTeacher);
    }

    public function test_password_is_hidden(): void
    {
        $user = User::factory()->create();
        $this->assertArrayNotHasKey('password', $user->toArray());
    }

    public function test_remember_token_is_hidden(): void
    {
        $user = User::factory()->create();
        $this->assertArrayNotHasKey('remember_token', $user->toArray());
    }

    public function test_unverified_factory_state(): void
    {
        $user = User::factory()->unverified()->create();
        $this->assertNull($user->email_verified_at);
    }

    public function test_user_soft_deletes(): void
    {
        $user = User::factory()->create();
        $user->delete();

        $this->assertSoftDeleted('users', ['id' => $user->id]);
    }

    /**
     * Create a mock panel object for testing canAccessPanel.
     */
    private function createMockPanel(string $id): object
    {
        return new class($id) {
            public function __construct(private string $id) {}
            public function getId(): string { return $this->id; }
        };
    }
}
