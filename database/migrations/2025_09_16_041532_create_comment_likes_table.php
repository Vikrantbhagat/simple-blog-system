<?php

// database/migrations/xxxx_xx_xx_create_comment_likes_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('comment_likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comment_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->boolean('is_like')->default(true); // true=like, false=dislike
            $table->timestamps();

            $table->unique(['comment_id', 'user_id']); 
        });
    }

    public function down(): void {
        Schema::dropIfExists('comment_likes');
    }
};
