<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['objectives', 'actions', 'initiatives'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->decimal('planned_value', 15, 2)->nullable()->after('end_date');
                $table->decimal('realized_value', 15, 2)->nullable()->after('planned_value');
            });
        }
    }

    public function down(): void
    {
        foreach (['objectives', 'actions', 'initiatives'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropColumn(['planned_value', 'realized_value']);
            });
        }
    }
};
