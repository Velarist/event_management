<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Intentionally left empty so the unique email constraint is not enforced.
        // Active registrations are still blocked by validation rules, while soft-deleted
        // registrations can be reused for a new account after deletion.
    }

    public function down(): void
    {
        // No-op for backwards compatibility because the unique constraint is not enforced.
    }
};