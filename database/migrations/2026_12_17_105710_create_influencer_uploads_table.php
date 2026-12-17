<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInfluencerUploadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   
public function up(): void
{
    Schema::create('influencer_uploads', function (Blueprint $table) {
        $table->id();
        $table->text('description')->nullable();
        $table->year('year')->nullable();
        $table->text('text')->nullable();
        $table->string('platform')->nullable();
        $table->string('logo')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('influencer_uploads');
}

}
