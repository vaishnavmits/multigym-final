<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gym_settings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->nullable()->unique();
            $table->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $table->unique('gym_id');
            $table->string('logo')->nullable();
            $table->string('theme')->nullable();
            $table->string('currency')->nullable();
            $table->string('timezone')->nullable();
            $table->string('business_hours')->nullable();
            $table->json('invoice_settings')->nullable();
            $table->decimal('tax_rate', 5, 2)->nullable();
            $table->string('language')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gym_settings');
    }
};
