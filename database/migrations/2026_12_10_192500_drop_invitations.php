<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Uitnodigen van nieuwe gebruikers is van de site gehaald (dec 2026). Deze migratie ruimt
 * de tabel invitations en de kolom users.invited_by op. Kan niet worden teruggedraaid.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('invitations');

        if (Schema::hasColumn('users', 'invited_by')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('invited_by');
            });
        }
    }

    public function down(): void
    {
        // Niet terug te draaien: de uitnodigingen zijn verwijderd.
    }
};
