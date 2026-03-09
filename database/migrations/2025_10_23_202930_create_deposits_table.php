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
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->string('method');
            $table->decimal('amount', 10, 2);
            $table->string('username');
            $table->string('country');
            $table->string('phone');
            $table->string('transaction');
            $table->enum('status', ['healthy', 'pending'])->default('pending');
            $table->string('image')->nullable();
            $table->string('image_hash')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
