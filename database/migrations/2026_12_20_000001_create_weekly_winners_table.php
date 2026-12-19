<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weekly_winners', function (Blueprint $table) {
            $table->id();
            $table->date('week_start');               // Monday of the completed week
            $table->foreignId('photo_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('position');  // 1 = winner, 2..3 runners-up
            $table->unsignedInteger('likes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->timestamps();

            $table->unique(['week_start', 'position']);
            $table->unique(['week_start', 'photo_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weekly_winners');
    }
};
