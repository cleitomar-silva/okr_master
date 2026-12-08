<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['objectives', 'actions', 'initiatives'] as $table) {
            Schema::table($table, function (Blueprint $table): void {
                $table->date('start_date')->nullable()->after('status');
                $table->date('end_date')->nullable()->after('start_date');
            });
        }
    }

    public function down(): void
    {
        foreach (['objectives', 'actions', 'initiatives'] as $table) {
            Schema::table($table, function (Blueprint $table): void {
                $table->dropColumn(['start_date', 'end_date']);
            });
        }
    }
};
