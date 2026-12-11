<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('registration_code', 100)->unique();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 50);
            $table->string('institution')->nullable()->comment('Congress: attendee institution');
            $table->enum('category', ['government', 'industry', 'academic', 'ngo', 'mui_board', 'islamic_org', 'public'])->nullable()->comment('Congress only');
            $table->string('position')->nullable()->comment('Congress only: job title');
            $table->string('city')->nullable()->comment('Congress only: home city');
            $table->string('company_name')->nullable()->comment('Expo only');
            $table->integer('booth_interest_qty')->nullable()->comment('Expo only, non-binding indication');
            $table->enum('registration_type', ['participant', 'visitor', 'exhibitor', 'sponsor', 'media'])->default('participant');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->string('locale_used', 5)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
