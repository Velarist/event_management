<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            if (! Schema::hasColumn('registrations', 'booth_unit_price')) {
                $table->unsignedBigInteger('booth_unit_price')->nullable()->after('booth_interest_qty');
            }

            if (! Schema::hasColumn('registrations', 'total_price')) {
                $table->unsignedBigInteger('total_price')->nullable()->after('booth_unit_price');
            }
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->string('status', 50)->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            if (Schema::hasColumn('registrations', 'booth_unit_price')) {
                $table->dropColumn('booth_unit_price');
            }

            if (Schema::hasColumn('registrations', 'total_price')) {
                $table->dropColumn('total_price');
            }
        });
    }
};
