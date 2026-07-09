<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            if (! Schema::hasColumn('subscription_plans', 'gym_limit')) {
                $table->integer('gym_limit')->nullable();
            }
            if (! Schema::hasColumn('subscription_plans', 'member_limit')) {
                $table->integer('member_limit')->nullable();
            }
            if (! Schema::hasColumn('subscription_plans', 'trainer_limit')) {
                $table->integer('trainer_limit')->nullable();
            }
            if (! Schema::hasColumn('subscription_plans', 'branch_limit')) {
                $table->integer('branch_limit')->nullable();
            }
            if (! Schema::hasColumn('subscription_plans', 'trial_days')) {
                $table->integer('trial_days')->default(14);
            }
            if (! Schema::hasColumn('subscription_plans', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            if (Schema::hasColumn('subscription_plans', 'description')) {
                $table->dropColumn('description');
            }
            if (Schema::hasColumn('subscription_plans', 'trial_days')) {
                $table->dropColumn('trial_days');
            }
            if (Schema::hasColumn('subscription_plans', 'branch_limit')) {
                $table->dropColumn('branch_limit');
            }
            if (Schema::hasColumn('subscription_plans', 'trainer_limit')) {
                $table->dropColumn('trainer_limit');
            }
            if (Schema::hasColumn('subscription_plans', 'member_limit')) {
                $table->dropColumn('member_limit');
            }
            if (Schema::hasColumn('subscription_plans', 'gym_limit')) {
                $table->dropColumn('gym_limit');
            }
        });
    }
};
