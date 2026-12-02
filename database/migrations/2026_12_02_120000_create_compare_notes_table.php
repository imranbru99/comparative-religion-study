<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compare_notes', function (Blueprint $table) {
            $table->id();
            $table->string('theme_name');
            $table->string('first_tradition');
            $table->string('second_tradition');
            $table->date('studied_on')->nullable();
            $table->boolean('checked')->default(false);
            $table->string('source_pair');
            $table->text('finding')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compare_notes');
    }
};
