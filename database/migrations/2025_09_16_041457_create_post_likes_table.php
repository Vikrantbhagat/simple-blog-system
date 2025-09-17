<?php

// database/migrations/xxxx_xx_xx_create_post_likes_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('post_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('is_like')->default(true); // true=like, false=dislike
            $table->timestamps();

            $table->unique(['post_id', 'user_id']); // each user can like/dislike only once
        });
    }

    public function down(): void {
        Schema::dropIfExists('post_likes');
    }
};
