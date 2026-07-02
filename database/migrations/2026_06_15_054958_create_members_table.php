<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {

            $table->id();

            $table->foreignId('gym_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->foreignId('membership_id')
                  ->nullable();

            $table->string('name');

            $table->string('email')->nullable();

            $table->string('password')->nullable();

            $table->string('phone');

            $table->text('address')->nullable();

            $table->date('dob')->nullable();

            $table->enum('gender', ['Male', 'Female', 'Other']);

            $table->date('join_date')->nullable();

            $table->date('expiry_date')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};