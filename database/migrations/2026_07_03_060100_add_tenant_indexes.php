<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            if (!Schema::hasColumn('members', 'gym_id')) {
                return;
            }
            $table->index('gym_id');
            $table->index('membership_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
        });

        Schema::table('trainers', function (Blueprint $table) {
            if (!Schema::hasColumn('trainers', 'gym_id')) {
                return;
            }
            $table->index('gym_id');
            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
        });

        Schema::table('memberships', function (Blueprint $table) {
            if (!Schema::hasColumn('memberships', 'gym_id')) {
                return;
            }
            $table->index('gym_id');
            $table->index('status');
            $table->index('created_at');
        });

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'member_id')) {
                return;
            }
            $table->index('member_id');
            $table->index('gym_id');
            $table->index('payment_date');
            $table->index('status');
            $table->index('created_at');
            $table->index('invoice_no');
        });

        Schema::table('workout_plans', function (Blueprint $table) {
            if (!Schema::hasColumn('workout_plans', 'member_id')) {
                return;
            }
            $table->index('member_id');
            $table->index('trainer_id');
            $table->index('created_at');
        });

        Schema::table('attendances', function (Blueprint $table) {
            if (!Schema::hasColumn('attendances', 'member_id')) {
                return;
            }
            $table->index('member_id');
            $table->index('date');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropIndex(['gym_id']);
            $table->dropIndex(['membership_id']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('trainers', function (Blueprint $table) {
            $table->dropIndex(['gym_id']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('memberships', function (Blueprint $table) {
            $table->dropIndex(['gym_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['member_id']);
            $table->dropIndex(['gym_id']);
            $table->dropIndex(['payment_date']);
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['invoice_no']);
        });

        Schema::table('workout_plans', function (Blueprint $table) {
            $table->dropIndex(['member_id']);
            $table->dropIndex(['trainer_id']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['member_id']);
            $table->dropIndex(['date']);
            $table->dropIndex(['created_at']);
        });
    }
};
