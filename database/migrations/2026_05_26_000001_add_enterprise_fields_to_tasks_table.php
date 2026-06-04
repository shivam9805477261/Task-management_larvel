<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (! Schema::hasColumn('tasks', 'creator_id')) {
                $table->foreignId('creator_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('tasks', 'team_lead_id')) {
                $table->foreignId('team_lead_id')->nullable()->after('creator_id')->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('tasks', 'priority')) {
                $table->string('priority')->default('Medium')->after('status');
            }

            if (! Schema::hasColumn('tasks', 'category')) {
                $table->string('category')->nullable()->after('priority');
            }

            if (! Schema::hasColumn('tasks', 'due_date')) {
                $table->date('due_date')->nullable()->after('category');
            }

            if (! Schema::hasColumn('tasks', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('due_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            foreach (['creator_id', 'team_lead_id'] as $column) {
                if (Schema::hasColumn('tasks', $column)) {
                    $table->dropConstrainedForeignId($column);
                }
            }

            foreach (['priority', 'category', 'due_date', 'completed_at'] as $column) {
                if (Schema::hasColumn('tasks', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
