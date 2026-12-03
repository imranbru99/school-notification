<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0367_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->boolean('closed_flag')->default(false);
            $table->text('entry_body')->nullable();
            $table->string('attachment_ref');
            $table->string('next_step');
            $table->text('diary_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0367_diary');
    }
};
