<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->index(['status', 'created_at']);
            $table->index('airline_id');
            $table->index('aircraft_id');
            $table->index('airport_id');
        });
    }

    public function down(): void
    {
        Schema::table('photos', function (Blueprint $table) {
            $table->dropIndex(['status', 'created_at']);
            $table->dropIndex(['airline_id']);
            $table->dropIndex(['aircraft_id']);
            $table->dropIndex(['airport_id']);
        });
    }
};
