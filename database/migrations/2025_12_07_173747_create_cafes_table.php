<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cafes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->text('description')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('price_range', 20); // cheap, moderate, expensive
            $table->json('operating_hours'); // {"monday": [{"open": "08:00", "close": "16:00"}], ...}
            $table->boolean('is_closed')->default(false);
            $table->string('status', 20)->default('pending'); // pending, approved, rejected
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->timestamps();
            
            $table->index(['latitude', 'longitude']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cafes');
    }
};