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
        Schema::create('proxmox_packages', function (Blueprint $table) {
            $table->id();
            $table->string('promox_package_name')->unique();
            $table->decimal('promox_package_capital', 10, 2);
            $table->decimal('promox_daily_income', 6, 2);
            $table->decimal('promox_total_returns', 10, 2)->nullable();
            $table->unsignedInteger('days');
            $table->decimal('promox_upline_bonus', 10, 2)->nullable();
            $table->unsignedInteger('daily_task')->nullable()->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promox_packages');
    }
};
