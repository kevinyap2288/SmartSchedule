<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('platform_id')->constrained()->onDelete('cascade');
            $table->foreignId('content_type_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('campaign_id')->nullable()->constrained()->onDelete('set null');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('media_url')->nullable();
            $table->datetime('scheduled_time');
            $table->datetime('actual_post_time')->nullable();
            $table->json('predicted_performance')->nullable(); // {likes, comments, reach, engagement_rate}
            $table->json('actual_performance')->nullable(); // {likes, comments, reach, engagement_rate}
            $table->enum('status', ['draft', 'scheduled', 'posted', 'cancelled'])->default('draft');
            $table->timestamps();
            
            $table->index(['user_id', 'scheduled_time']);
            $table->index(['status', 'scheduled_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};

