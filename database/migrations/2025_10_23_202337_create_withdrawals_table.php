<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('username'); // Username of the user
            $table->string('phone'); // Phone number
            $table->string('method'); // Phone number
            $table->string('country'); // Country (Kenya, Zambia, Nigeria, etc.)
            $table->decimal('amount', 15, 2); // Withdrawal amount
            $table->decimal('charge', 15, 2)->default(0); // Transaction fee
            $table->enum('status', ['approved', 'pending', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};
