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
                $table->string('status', 20)
                    ->default('planejado')
                    ->after('name');
            });
        }
    }

    public function down(): void
    {
        foreach (['objectives', 'actions', 'initiatives'] as $table) {
            Schema::table($table, function (Blueprint $table): void {
                $table->dropColumn('status');
            });
        }
    }
};
