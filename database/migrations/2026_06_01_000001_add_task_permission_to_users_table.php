<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'task_permission')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('task_permission')
                ->default('edit')
                ->after('role');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('users', 'task_permission')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('task_permission');
        });
    }
};
