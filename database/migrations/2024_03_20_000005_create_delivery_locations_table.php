<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_id')->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->nullable()->constrained()->cascadeOnDelete();
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->decimal('speed', 5, 2)->nullable(); // km/h
            $table->decimal('heading', 5, 2)->nullable(); // degrees
            $table->decimal('accuracy', 5, 2)->nullable(); // meters
            $table->decimal('altitude', 6, 2)->nullable(); // meters
            $table->string('provider')->nullable(); // GPS, Network, etc.
            $table->string('address')->nullable(); // Reverse geocoded address
            $table->json('metadata')->nullable(); // Additional location data
            $table->timestamp('recorded_at');
            $table->timestamps();

            // Index for efficient querying of recent locations
            $table->index(['delivery_id', 'recorded_at']);
            $table->index(['package_id', 'recorded_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_locations');
    }
};
