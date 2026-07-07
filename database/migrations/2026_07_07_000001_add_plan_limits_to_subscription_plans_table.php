<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->unsignedInteger('gym_limit')->nullable()->after('billing_interval');
            $table->unsignedInteger('member_limit')->nullable()->after('gym_limit');
            $table->unsignedInteger('trainer_limit')->nullable()->after('member_limit');
        });
    }

    public function down(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->dropColumn(['gym_limit', 'member_limit', 'trainer_limit']);
        });
    }
};
