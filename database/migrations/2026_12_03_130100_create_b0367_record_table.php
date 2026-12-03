<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0367_record', function (Blueprint $table) {
            $table->id();
            $table->string('student_code');
            $table->string('course_name');
            $table->date('session_on')->nullable();
            $table->boolean('present_flag')->default(false);
            $table->string('location_name');
            $table->string('external_ref');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0367_record');
    }
};
