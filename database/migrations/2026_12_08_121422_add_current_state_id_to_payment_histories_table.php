<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddCurrentStateIdToPaymentHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payment_histories', function (Blueprint $table) {
            $table->unsignedBigInteger('current_state_id')
                ->nullable()
                ->after('completed_by');
        });

        DB::statement("
            UPDATE payment_histories
            INNER JOIN users ON users.id = payment_histories.user_id
            SET payment_histories.current_state_id = users.current_state_id
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payment_histories', function (Blueprint $table) {
            $table->dropColumn('current_state_id');
        });
    }
}
