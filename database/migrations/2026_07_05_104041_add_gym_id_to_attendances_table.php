<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            if (!Schema::hasColumn('attendances', 'gym_id')) {

                $table->foreignId('gym_id')
                    ->nullable()
                    ->after('member_id')
                    ->constrained('gyms')
                    ->cascadeOnDelete();

            }

        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            if (Schema::hasColumn('attendances', 'gym_id')) {

                $table->dropForeign(['gym_id']);
                $table->dropColumn('gym_id');

            }

        });
    }
};