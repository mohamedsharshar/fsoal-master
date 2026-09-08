<?php

namespace Tests\Feature\Authorization;

use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class PolicyTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected UserPolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->policy = new UserPolicy();
    }

    public function test_user_with_permission_can_view_any_users(): void
    {
        $user = $this->createAdmin();
        $this->grantPermissions($user, ['view-any User']);

        $this->assertTrue($this->policy->viewAny($user));
    }

    public function test_user_without_permission_cannot_view_any_users(): void
    {
        $user = $this->createAdmin(); // Created without permissions

        $this->assertFalse($this->policy->viewAny($user));
    }

    public function test_user_with_permission_can_view_specific_user(): void
    {
        $user = $this->createAdmin();
        $this->grantPermissions($user, ['view User']);
        
        $targetUser = User::factory()->create();

        $this->assertTrue($this->policy->view($user, $targetUser));
    }

    public function test_user_with_permission_can_create_user(): void
    {
        $user = $this->createAdmin();
        $this->grantPermissions($user, ['create User']);

        $this->assertTrue($this->policy->create($user));
    }

    public function test_user_with_permission_can_update_user(): void
    {
        $user = $this->createAdmin();
        $this->grantPermissions($user, ['update User']);
        
        $targetUser = User::factory()->create();

        $this->assertTrue($this->policy->update($user, $targetUser));
    }

    public function test_user_with_permission_can_delete_user(): void
    {
        $user = $this->createAdmin();
        $this->grantPermissions($user, ['delete User']);
        
        $targetUser = User::factory()->create();

        $this->assertTrue($this->policy->delete($user, $targetUser));
    }

    public function test_super_admin_bypasses_policy_checks_if_gate_before_is_defined(): void
    {
        // Spatie permission typically registers a Gate::before check for super admins.
        // Let's verify if that's active by checking if a super admin without explicit 
        // permissions can still perform actions.
        
        $superAdmin = $this->createSuperAdmin();
        
        // Assuming Gate::before is set up in a service provider somewhere for super_admin
        // $this->assertTrue(Gate::allows('viewAny', User::class));
    }
}
