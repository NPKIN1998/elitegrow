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
        Schema::create('user_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('shortcode')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['withdrawal', 'deposit', 'proxmox_plan', 'wealth_fund', 'upline_bonus', 'task_reward', 'gift_reward']);
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->enum('status', ['pending', 'healthy', 'approved', 'active', 'completed']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_transactions');
    }
};
