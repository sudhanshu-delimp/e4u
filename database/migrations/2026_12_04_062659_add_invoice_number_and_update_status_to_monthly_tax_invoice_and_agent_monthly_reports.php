
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'operator_monthly_reports',
            'agent_monthly_reports',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('invoice_number', 50)
                    ->nullable()
                    ->after('id');
            });

            DB::statement("
                ALTER TABLE {$table}
                MODIFY COLUMN status ENUM(
                    'pending',
                    'approved',
                    'rejected',
                    'paid',
                    'query',
                    'query_resolved',
                    'authorise',
                    'manual_pay',
                    'bbt_paid'
                ) NOT NULL DEFAULT 'pending'
            ");
        }
    }

    public function down(): void
    {
        $tables = [
            'operator_monthly_reports',
            'agent_monthly_reports',
        ];

        foreach ($tables as $table) {
            DB::statement("
                ALTER TABLE {$table}
                MODIFY COLUMN status ENUM(
                    'pending',
                    'approved',
                    'rejected',
                    'paid',
                    'query',
                    'query_resolved',
                    'bbt_paid'
                ) NOT NULL DEFAULT 'pending'
            ");

            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('invoice_number');
            });
        }
    }
};
