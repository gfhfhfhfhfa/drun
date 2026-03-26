<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('people1', function (Blueprint $table) {
            $table->id();
            $table->string('name1')->comment('привет');
            $table->string('name2')->comment('как дела?');
            $table->string('name3')->comment('что делаешь?');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('people1');
    }
};
