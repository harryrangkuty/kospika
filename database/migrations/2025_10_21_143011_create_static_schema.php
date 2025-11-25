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
        // CONFIGURATIONS
        Schema::create('configurations', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('label')->nullable();
            $table->text('value')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });

        //CODE REGISTER
        Schema::create('code_registers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->integer('last_number')->unsigned();
            $table->date('last_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('code_registers');
        Schema::dropIfExists('configurations');
    }
};
