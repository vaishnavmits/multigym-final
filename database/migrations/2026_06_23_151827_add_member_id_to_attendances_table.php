<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            // member_id
            if (!Schema::hasColumn('attendances', 'member_id')) {
                $table->foreignId('member_id')
                    ->nullable()
                    ->after('id')
                    ->constrained()
                    ->onDelete('cascade');
            }

            // date
            if (!Schema::hasColumn('attendances', 'date')) {
                $table->date('date')->nullable();
            }

            // check_in
            if (!Schema::hasColumn('attendances', 'check_in')) {
                $table->time('check_in')->nullable();
            }

            // check_out
            if (!Schema::hasColumn('attendances', 'check_out')) {
                $table->time('check_out')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {

            if (Schema::hasColumn('attendances', 'member_id')) {
                $table->dropForeign(['member_id']);
                $table->dropColumn('member_id');
            }

            if (Schema::hasColumn('attendances', 'date')) {
                $table->dropColumn('date');
            }

            if (Schema::hasColumn('attendances', 'check_in')) {
                $table->dropColumn('check_in');
            }

            if (Schema::hasColumn('attendances', 'check_out')) {
                $table->dropColumn('check_out');
            }
        });
    }
};