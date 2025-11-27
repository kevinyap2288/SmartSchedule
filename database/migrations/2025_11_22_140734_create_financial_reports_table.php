<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('period', ['weekly', 'monthly', 'yearly']);
            $table->date('period_start');
            $table->date('period_end');
            $table->decimal('total_income', 15, 2)->default(0);
            $table->decimal('total_expenses', 15, 2)->default(0);
            $table->decimal('net_profit', 15, 2)->default(0);
            $table->json('forecast')->nullable(); // Forecast data for next period
            $table->json('breakdown')->nullable(); // Income/expense breakdown by source
            $table->timestamps();
            
            $table->index(['user_id', 'period', 'period_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_reports');
    }
};

