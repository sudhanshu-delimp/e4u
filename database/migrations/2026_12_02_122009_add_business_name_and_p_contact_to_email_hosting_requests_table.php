<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBusinessNameAndPContactToEmailHostingRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
     public function up(): void
    {
        Schema::table('email_hosting_requests', function (Blueprint $table) {
            $table->string('business_name')->nullable()->after('updated_by');
            $table->string('p_contact')->nullable()->after('business_name');

            $table->string('first_name')->nullable()->change();
            $table->string('last_name')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('email_hosting_requests', function (Blueprint $table) {
            $table->dropColumn(['business_name', 'p_contact']);

            $table->string('first_name')->nullable(false)->change();
            $table->string('last_name')->nullable(false)->change();
        });
    }
}
