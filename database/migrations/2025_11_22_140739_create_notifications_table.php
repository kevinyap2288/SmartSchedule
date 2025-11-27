<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('message');
            $table->enum('type', ['reminder', 'deadline', 'post_scheduled', 'campaign_update', 'financial_alert', 'team_update', 'system'])->default('system');
            $table->datetime('due_date')->nullable();
            $table->boolean('is_read')->default(false);
            $table->string('related_type')->nullable(); // post, campaign, task, etc.
            $table->unsignedBigInteger('related_id')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'is_read']);
            $table->index(['type', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

