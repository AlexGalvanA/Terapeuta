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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

        // Personal data
        $table->string('first_name'); // nombre
        $table->string('paternal_last_name'); // apellido paterno
        $table->string('maternal_last_name')->nullable(); // apellido materno

        $table->date('birth_date');

        $table->enum('gender', ['male', 'female']);
        $table->string('occupation')->nullable();
        $table->text('address')->nullable();

        // Marital status
        $table->enum('marital_status', [
            'single', 'married', 'divorced', 'widowed', 'free_union'
        ])->nullable();

        // Contact
        $table->string('home_phone')->nullable();
        $table->string('mobile_phone')->nullable();
        $table->string('email')->nullable()->unique();

        // Medical
        $table->text('chronic_diseases')->nullable();
        $table->text('observations')->nullable();

        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
