<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('airline_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('aircraft_id')->nullable()->constrained('aircrafts')->nullOnDelete();
            $table->foreignId('airport_id')->nullable()->constrained()->nullOnDelete();
            $table->string('registration')->nullable();
            $table->boolean('is_virtual')->default(false);
            $table->string('image_path');
            $table->string('thumbnail_path')->nullable();
            $table->enum('status', ['visible', 'hidden'])->default('visible');
            $table->date('taken_at')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('registration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
