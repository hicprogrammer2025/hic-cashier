<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_school_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('program_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade')
                ->nullOnDelete();
            $table->foreignId('year_level_id')
                ->nullable()
                ->constrained()
                ->onDelete('cascade')
                ->nullOnDelete();
            $table->string('academic_year')->nullable();
            $table->enum('semester', ['FIRST', 'SECOND', 'SUMMER'])->nullable();
            $table->integer('total_units');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('student_school_years');
    }
};
