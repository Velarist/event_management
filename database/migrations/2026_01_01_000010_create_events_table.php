<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name_en');
            $table->string('name_id');
            $table->string('slug')->unique();
            $table->enum('type', ['congress', 'expo'])->default('congress');
            $table->text('description_en')->nullable();
            $table->text('description_id')->nullable();
            $table->string('venue_en')->nullable();
            $table->string('venue_id')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->integer('expected_attendance')->nullable();
            $table->string('banner')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_id')->nullable();
            $table->string('meta_description_en')->nullable();
            $table->string('meta_description_id')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
