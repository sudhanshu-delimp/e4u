<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddAdjustmentAmountAndNetAmountToPaymentItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payment_items', function (Blueprint $table) {
            $table->decimal('adjustment_amount', 10, 2)->default(0)->after('amount');
            $table->decimal('net_amount', 10, 2)->default(0)->after('adjustment_amount');
        });

        DB::table('payment_items')
        ->join('payment_histories', 'payment_histories.id', '=', 'payment_items.payment_history_id')
        ->where('payment_histories.service', 'Profile Upgrade')
        ->update([
        'payment_items.adjustment_amount' => DB::raw('payment_items.amount - payment_histories.amount'),
        'payment_items.net_amount' => DB::raw('payment_items.amount - (payment_items.amount - payment_histories.amount)'),
        ]);

        DB::table('payment_items')
        ->where('adjustment_amount', 0)
        ->update([
        'net_amount' => DB::raw('COALESCE(amount, 0)'),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payment_items', function (Blueprint $table) {
            $table->dropColumn(['adjustment_amount', 'net_amount']);
        });
    }
}
