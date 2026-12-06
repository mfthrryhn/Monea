
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('savings_goal_id')
                ->nullable()
                ->after('to_allocation_id')
                ->constrained('savings_goals')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['savings_goal_id']);
            $table->dropColumn('savings_goal_id');
        });
    }
};
