<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->json('booth_numbers')->nullable()->after('booth_number');
            $table->dropUnique('registrations_booth_number_unique');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->unique('booth_number');
            $table->dropColumn('booth_numbers');
        });
    }
};