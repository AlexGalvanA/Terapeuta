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
        Schema::create('studies', function (Blueprint $table) {
       $table->id();
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->enum('type', ['clinical_analysis', 'radiography']);
        $table->string('name');
        $table->string('file_path');
        $table->text('notes')->nullable();
        $table->date('study_date');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('studies');
    }
};
