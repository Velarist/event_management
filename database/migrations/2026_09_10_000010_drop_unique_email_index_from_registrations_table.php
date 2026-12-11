<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasIndex('registrations', 'registrations_email_unique')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->dropUnique('registrations_email_unique');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasIndex('registrations', 'registrations_email_unique')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->unique('email', 'registrations_email_unique');
            });
        }
    }
};
