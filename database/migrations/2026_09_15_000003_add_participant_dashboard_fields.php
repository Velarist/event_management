<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('events', 'location')) {
            Schema::table('events', function (Blueprint $table) {
                $table->string('location')->nullable()->after('venue_id');
            });
        }

        Schema::table('events', function (Blueprint $table) {
            $table->text('location_address')->nullable()->after('location');
            $table->string('location_map_url')->nullable()->after('location_address');
            $table->string('guidebook_file')->nullable()->after('location_map_url');
        });

        Schema::table('agenda_sessions', function (Blueprint $table) {
            $table->string('track_group')->nullable()->after('location');
            $table->unsignedInteger('capacity')->nullable()->after('track_group');
            $table->string('material_file')->nullable()->after('capacity');
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->foreignId('selected_track_id')->nullable()->after('event_id')->constrained('agenda_sessions')->nullOnDelete();
            $table->string('certificate_number')->nullable()->unique()->after('checked_in_by');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropForeign(['selected_track_id']);
            $table->dropUnique(['certificate_number']);
            $table->dropColumn(['selected_track_id', 'certificate_number']);
        });

        Schema::table('agenda_sessions', function (Blueprint $table) {
            $table->dropColumn(['track_group', 'capacity', 'material_file']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['location_address', 'location_map_url', 'guidebook_file']);
        });
    }
};
