<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateViewerTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('viewer_templates', function (Blueprint $table) {
            $table->id();
            $table->string('identifier')->unique();
            $table->string('title');
            $table->text('text');
            $table->enum('status', ['active', 'inactive','suspend'])
                  ->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viewer_templates');
    }
}
