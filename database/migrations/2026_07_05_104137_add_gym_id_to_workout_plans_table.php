<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('workout_plans', function (Blueprint $table) {

            if (!Schema::hasColumn('workout_plans', 'gym_id')) {

                $table->foreignId('gym_id')
                    ->nullable()
                    ->after('trainer_id')
                    ->constrained('gyms')
                    ->cascadeOnDelete();

            }

        });
    }

    public function down(): void
    {
        Schema::table('workout_plans', function (Blueprint $table) {

            if (Schema::hasColumn('workout_plans', 'gym_id')) {

                $table->dropForeign(['gym_id']);
                $table->dropColumn('gym_id');

            }

        });
    }
};