<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('operator_monthly_reports', function (Blueprint $table) {
            $table->decimal('commission_amount', 10, 2)
                  ->default(2)
                  ->after('fees');

            $table->enum('amount_type', ['percent', 'fixed'])
                  ->default('percent')
                  ->after('commission_amount');
        });
    }

    public function down(): void
    {
        Schema::table('operator_monthly_reports', function (Blueprint $table) {
            $table->dropColumn(['commission_amount', 'amount_type']);
        });
    }
};
