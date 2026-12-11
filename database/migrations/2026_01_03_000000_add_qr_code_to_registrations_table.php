<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('qr_code', 100)->nullable()->after('registration_code');
        });

        DB::table('registrations')
            ->whereNull('qr_code')
            ->orderBy('id')
            ->eachById(function (object $registration): void {
                DB::table('registrations')
                    ->where('id', $registration->id)
                    ->update(['qr_code' => $registration->registration_code]);
            });

        Schema::table('registrations', function (Blueprint $table) {
            $table->unique('qr_code');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropUnique(['qr_code']);
            $table->dropColumn('qr_code');
        });
    }
};
