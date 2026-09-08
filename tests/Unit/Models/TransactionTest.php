<?php

namespace Tests\Unit\Models;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_type_constants_are_defined(): void
    {
        $this->assertEquals(1, Transaction::TYPE_SUBSCRIPTION);
        $this->assertEquals(2, Transaction::TYPE_WALLET_TOPUP);
        $this->assertEquals(3, Transaction::TYPE_LESSON_PAYMENT);
        $this->assertEquals(4, Transaction::TYPE_REFUND);
        $this->assertEquals(5, Transaction::TYPE_TEACHER_PAYMENT);
        $this->assertEquals(7, Transaction::TYPE_REFERRAL_EARN);
        $this->assertEquals(8, Transaction::TYPE_BOOK_LESSON);
        $this->assertEquals(9, Transaction::TYPE_BOOK_PRIVATE_LESSON);
        $this->assertEquals(10, Transaction::TYPE_RECHARGE_WALLET);
        $this->assertEquals(11, Transaction::TYPE_CANCEL_CLASS);
    }

    public function test_status_constants_are_defined(): void
    {
        $this->assertEquals(0, Transaction::STATUS_PENDING);
        $this->assertEquals(1, Transaction::STATUS_COMPLETED);
        $this->assertEquals(2, Transaction::STATUS_FAILED);
        $this->assertEquals(3, Transaction::STATUS_IN_PROGRESS);
    }

    public function test_types_returns_array(): void
    {
        $types = Transaction::types();
        $this->assertIsArray($types);
        $this->assertArrayHasKey(Transaction::TYPE_SUBSCRIPTION, $types);
        $this->assertArrayHasKey(Transaction::TYPE_BOOK_LESSON, $types);
    }

    public function test_statuses_returns_array(): void
    {
        $statuses = Transaction::statuses();
        $this->assertIsArray($statuses);
        $this->assertArrayHasKey(Transaction::STATUS_COMPLETED, $statuses);
        $this->assertArrayHasKey(Transaction::STATUS_PENDING, $statuses);
    }

    public function test_get_status_match_returns_correct_status(): void
    {
        $this->assertEquals(Transaction::STATUS_PENDING, Transaction::getStatusMatch('pending'));
        $this->assertEquals(Transaction::STATUS_COMPLETED, Transaction::getStatusMatch('completed'));
        $this->assertEquals(Transaction::STATUS_FAILED, Transaction::getStatusMatch('failed'));
        $this->assertEquals(Transaction::STATUS_IN_PROGRESS, Transaction::getStatusMatch('in_progress'));
    }

    public function test_get_status_match_defaults_to_pending(): void
    {
        $this->assertEquals(Transaction::STATUS_PENDING, Transaction::getStatusMatch('unknown'));
    }

    public function test_transaction_auto_increments_number(): void
    {
        $user = User::factory()->create();

        $t1 = Transaction::create([
            'user_id' => $user->id,
            'from_user_id' => $user->id,
            'amount' => 100,
            'type' => Transaction::TYPE_WALLET_TOPUP,
            'status' => Transaction::STATUS_PENDING,
        ]);

        $t2 = Transaction::create([
            'user_id' => $user->id,
            'from_user_id' => $user->id,
            'amount' => 200,
            'type' => Transaction::TYPE_WALLET_TOPUP,
            'status' => Transaction::STATUS_PENDING,
        ]);

        $this->assertEquals(1, $t1->number);
        $this->assertEquals(2, $t2->number);
    }

    public function test_transaction_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'from_user_id' => $user->id,
            'amount' => 100,
            'type' => Transaction::TYPE_WALLET_TOPUP,
            'status' => Transaction::STATUS_PENDING,
        ]);

        $this->assertNotNull($transaction->user);
        $this->assertEquals($user->id, $transaction->user->id);
    }

    public function test_transaction_belongs_to_receiver(): void
    {
        $sender = User::factory()->create();
        $receiver = User::factory()->create();

        $transaction = Transaction::create([
            'user_id' => $sender->id,
            'from_user_id' => $sender->id,
            'to_user_id' => $receiver->id,
            'amount' => 100,
            'type' => Transaction::TYPE_BOOK_LESSON,
            'status' => Transaction::STATUS_PENDING,
        ]);

        $this->assertNotNull($transaction->reciever);
        $this->assertEquals($receiver->id, $transaction->reciever->id);
    }

    public function test_get_status_translated_returns_string(): void
    {
        $result = Transaction::getStatusTranslated(Transaction::STATUS_COMPLETED);
        $this->assertIsString($result);
    }

    public function test_get_status_translated_default(): void
    {
        $result = Transaction::getStatusTranslated(999);
        $this->assertEquals('N/A', $result);
    }
}
