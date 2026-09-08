<?php

namespace Tests\Feature\Database;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MigrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasColumns('users', [
            'id', 'name', 'lname', 'email', 'phone', 'role_id', 'status', 'password'
        ]));
    }

    public function test_transactions_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('transactions'));
        $this->assertTrue(Schema::hasColumns('transactions', [
            'id', 'number', 'user_id', 'from_user_id', 'to_user_id', 'amount', 'type', 'status'
        ]));
    }

    public function test_teacher_groups_table_has_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('teacher_groups'));
        $this->assertTrue(Schema::hasColumns('teacher_groups', [
            'id', 'teacher_id', 'price_per_student', 'status'
        ]));
    }
}
