<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $t) {
            $t->timestampTz('served_at')->nullable()->after('approved_by');
            $t->foreignId('served_by')->nullable()->after('served_at')
                ->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $t) {
            $t->dropConstrainedForeignId('served_by');
            $t->dropColumn('served_at');
        });
    }
};
