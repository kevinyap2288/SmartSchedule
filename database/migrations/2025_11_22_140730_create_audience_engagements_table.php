<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audience_engagements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('platform_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->json('active_hours'); // Array of hours when audience is most active
            $table->json('interactions'); // {likes, comments, shares, views}
            $table->json('trending_topics'); // Array of trending topics
            $table->integer('total_reach')->default(0);
            $table->decimal('engagement_rate', 5, 2)->default(0);
            $table->timestamps();
            
            $table->index(['user_id', 'platform_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audience_engagements');
    }
};

