<?php

use App\Models\AppUser;
use App\Models\Transaction;
use Illuminate\Support\Facades\Schema;

test('transactions table contains the default income and expense records', function () {
    expect(Schema::hasColumns('transactions', [
        'transaction_id',
        'app_user_id',
        'title',
        'amount',
        'type',
        'category',
        'date',
        'created_at',
        'updated_at',
    ]))->toBeTrue();

    $this->assertDatabaseHas('transactions', [
        'type' => 'income',
        'title' => 'Initial Income',
        'amount' => 0,
    ]);

    $this->assertDatabaseHas('transactions', [
        'type' => 'expense',
        'title' => 'Initial Expense',
        'amount' => 0,
    ]);
});

test('users can list and create transactions without authorization', function () {
    $user = AppUser::create([
        'app_user_name' => 'Transaction User',
        'email' => 'transactions@example.com',
        'password' => 'secret123',
        'api_token' => 'transactions-token',
    ]);

    $createResponse = $this->postJson('/api/transactions', [
        'title' => 'Salary',
        'amount' => 2500,
        'type' => 'income',
        'category' => 'Work',
        'date' => '2026-08-28',
    ]);

    $createResponse->assertCreated()
        ->assertJsonPath('data.title', 'Salary')
        ->assertJsonPath('data.app_user_id', $user->app_user_id);

    $this->getJson('/api/transactions')
        ->assertOk()
        ->assertJsonPath('data.0.title', 'Salary');
});

test('dashboard returns totals and recent transactions without authorization', function () {
    $user = AppUser::create([
        'app_user_name' => 'Dashboard User',
        'email' => 'dashboard-api@example.com',
        'password' => 'secret123',
        'api_token' => 'dashboard-token',
    ]);

    $user->transactions()->createMany([
        ['title' => 'Income', 'amount' => 1000, 'type' => 'income', 'category' => 'Work', 'date' => '2026-08-27'],
        ['title' => 'Expense', 'amount' => 250, 'type' => 'expense', 'category' => 'Food', 'date' => '2026-08-28'],
    ]);

    $this->getJson('/api/dashboard')
        ->assertOk()
        ->assertJsonPath('total_balance', 750)
        ->assertJsonPath('total_income', 1000)
        ->assertJsonPath('total_expenses', 250)
        ->assertJsonPath('recent_transactions.0.title', 'Expense');
});

test('users can delete transactions without authorization', function () {
    $user = AppUser::create([
        'app_user_name' => 'Delete User',
        'email' => 'delete-api@example.com',
        'password' => 'secret123',
        'api_token' => 'delete-token',
    ]);
    $transaction = Transaction::create([
        'app_user_id' => $user->app_user_id,
        'title' => 'To Delete',
        'amount' => 10,
        'type' => 'expense',
        'category' => 'Other',
        'date' => '2026-08-28',
    ]);

    $this->deleteJson('/api/transactions/'.$transaction->transaction_id)
        ->assertOk()
        ->assertJsonPath('message', 'Transaction deleted successfully.');

    $this->assertDatabaseMissing('transactions', ['transaction_id' => $transaction->transaction_id]);
});

test('creating a transaction auto assigns the app user id', function () {
    $user = AppUser::create([
        'app_user_name' => 'Auto User',
        'email' => 'auto-user@example.com',
        'password' => 'secret123',
    ]);

    $this->postJson('/api/transactions', [
        'title' => 'Salary',
        'amount' => 2500,
        'type' => 'income',
        'category' => 'Work',
        'date' => '2026-08-28',
    ])->assertCreated()
        ->assertJsonPath('data.app_user_id', $user->app_user_id);
});
