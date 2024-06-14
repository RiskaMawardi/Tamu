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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->dateTime('check_in_time');
            $table->dateTime('check_out_time')->nullable();
            $table->string('address')->nullable();
            $table->string('institution')->nullable();
            $table->integer('number_of_people')->nullable();
            $table->string('phone_number', 15)->nullable();
            $table->string('nik', 20)->nullable();
            // $table->text('purpose')->nullable();
            // $table->string('pic')->nullable();
            // $table->string('department')->nullable();
            $table->enum('status', ['0', '1','2'])->default('0');
            $table->string('inputBy');
            $table->string('validator')->nullable();
            $table->time('janji_temu')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
