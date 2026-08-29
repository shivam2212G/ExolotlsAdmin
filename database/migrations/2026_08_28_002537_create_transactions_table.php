<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('transaction_id');
            $table->unsignedBigInteger('app_user_id');
            $table->string('title');
            $table->decimal('amount', 10, 2);
            $table->enum('type', ['income', 'expense']);
            $table->string('category');
            $table->date('date');
            $table->timestamps();

            $table->foreign('app_user_id')
                ->references('app_user_id')
                ->on('app_users')
                ->cascadeOnDelete();
        });

        $appUserId = DB::table('app_users')->value('app_user_id');

        DB::table('transactions')->insert([
            [
                'app_user_id' => $appUserId,
                'title' => 'Initial Income',
                'amount' => 0,
                'type' => 'income',
                'category' => 'General',
                'date' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'app_user_id' => $appUserId,
                'title' => 'Initial Expense',
                'amount' => 0,
                'type' => 'expense',
                'category' => 'General',
                'date' => now()->toDateString(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
