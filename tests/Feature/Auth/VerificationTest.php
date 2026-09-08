<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Models\Verification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Modules\Auth\Livewire\Auth\Verify;
use Tests\TestCase;

class VerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_verify_component_redirects_if_no_email_provided(): void
    {
        Livewire::test(Verify::class)
            ->assertRedirect(route('notfound'));
    }

    public function test_verify_component_redirects_if_user_not_found(): void
    {
        Livewire::test(Verify::class, ['email' => 'nonexistent@example.com'])
            ->assertRedirect(route('notfound'));
    }

    public function test_verify_component_redirects_if_already_verified(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);

        Livewire::test(Verify::class, ['email' => $user->email])
            ->assertRedirect(route('home'));
    }

    public function test_verify_component_sends_otp_on_mount(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create();

        Livewire::test(Verify::class, ['email' => $user->email])
            ->assertStatus(200)
            ->assertSet('email', $user->email)
            ->assertSet('time_remaining', 60);

        $this->assertDatabaseHas('verifications', [
            'email' => $user->email,
            'user_id' => $user->id,
        ]);
        
        // Ensure email was sent (assuming VerifyUserMail is sent)
        Mail::assertSent(\Modules\Auth\Emails\VerifyUserMail::class);
    }

    public function test_resend_otp_works(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create();

        $component = Livewire::test(Verify::class, ['email' => $user->email]);
        
        // Clear the first verification that was created on mount
        Verification::truncate();
        
        $component->call('ResendOtp')
            ->assertSet('time_remaining', 60);

        $this->assertDatabaseHas('verifications', [
            'email' => $user->email,
        ]);
    }

    public function test_rate_limiting_prevents_too_many_requests(): void
    {
        Mail::fake();

        $user = User::factory()->unverified()->create();

        // Simulate 3 existing requests in the last hour
        for ($i = 0; $i < 3; $i++) {
            Verification::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'code' => '1234',
                'token' => 'token' . $i,
                'expire' => time() + 3600,
            ]);
        }

        Livewire::test(Verify::class, ['email' => $user->email])
            ->assertSessionHas('error', 'لقد تم تجاوز حد الطلبات في الساعة الماضية');
    }
}
