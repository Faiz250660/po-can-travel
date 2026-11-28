<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bus_routes', function (Blueprint $table) {
            $table->id();
            $table->string('origin');
            $table->string('destination');
            $table->unsignedInteger('distance_km');
            $table->unsignedInteger('duration_minutes');
            $table->timestamps();
            $table->unique(['origin', 'destination']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bus_routes');
    }
};
