<?php

namespace Tests\Unit\Services;

use App\Models\Transaction;
use App\Models\User;
use App\Models\UserBalance;
use App\Services\TelrPaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelrPaymentServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TelrPaymentService $service;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Mock config so the service can instantiate properly without actual keys
        config([
            'services.telr.store_id' => '12345',
            'services.telr.auth_key' => 'test_key',
            'services.telr.test_mode' => '1',
            'services.telr.currency' => 'SAR',
        ]);

        $this->service = new TelrPaymentService();
    }

    public function test_create_payment_with_wallet_flow(): void
    {
        $user = User::factory()->create();
        
        // Give user enough balance
        UserBalance::create([
            'user_id' => $user->id,
            'balance' => 1000,
        ]);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'from_user_id' => $user->id,
            'amount' => 100,
            'type' => Transaction::TYPE_BOOK_LESSON,
            'status' => Transaction::STATUS_PENDING,
            'currency' => 'SAR',
        ]);

        // When payment method is wallet, it should return success response directly
        // and bypass the Telr API call
        $response = $this->service->createPayment($transaction->id, 'wallet');

        $this->assertTrue($response['success']);
        $this->assertEquals($transaction->id, $response['order_id']);
        
        // Let's verify the transaction is NOT updated to completed yet,
        // because verifyPayment is what usually finalizes it, or the caller does.
        // In the current service implementation, createPayment returns a success array 
        // with the transaction ID for wallet payments.
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => Transaction::STATUS_PENDING,
        ]);
    }

    public function test_create_payment_with_insufficient_wallet_balance(): void
    {
        $user = User::factory()->create();
        
        // Give user insufficient balance
        UserBalance::create([
            'user_id' => $user->id,
            'balance' => 50,
        ]);

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'from_user_id' => $user->id,
            'amount' => 100,
            'type' => Transaction::TYPE_BOOK_LESSON,
            'status' => Transaction::STATUS_PENDING,
            'currency' => 'SAR',
        ]);

        $response = $this->service->createPayment($transaction->id, 'wallet');

        $this->assertFalse($response['success']);
        $this->assertEquals('Insufficient wallet balance', $response['message']);
    }

    public function test_create_payment_with_telr(): void
    {
        $user = User::factory()->create();

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'from_user_id' => $user->id,
            'amount' => 100,
            'type' => Transaction::TYPE_WALLET_TOPUP,
            'status' => Transaction::STATUS_PENDING,
            'currency' => 'SAR',
            'number' => '123456789'
        ]);

        // Mock the Telr API response
        Http::fake([
            'secure.telr.com/api/order.json' => Http::response([
                'order' => [
                    'ref' => '040000000',
                    'url' => 'https://secure.telr.com/gateway/process.html?o=040000000'
                ]
            ], 200)
        ]);

        $response = $this->service->createPayment($transaction->id, 'telr');

        $this->assertTrue($response['success']);
        $this->assertEquals('https://secure.telr.com/gateway/process.html?o=040000000', $response['url']);
        
        // Transaction should be updated with Telr reference
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'payment_reference' => '040000000',
            'status' => Transaction::STATUS_PENDING,
        ]);
    }

    public function test_create_payment_fails_if_transaction_not_found(): void
    {
        $response = $this->service->createPayment(9999, 'telr');
        
        $this->assertFalse($response['success']);
        $this->assertEquals('Transaction not found', $response['message']);
    }
}
