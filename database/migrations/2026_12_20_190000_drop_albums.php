<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Albums zijn van de site gehaald (dec 2026). Ruimt de tabel albums op, de foto's (media) en tags
 * die bij albums hoorden, en de rechten create/view/update/delete:album. Kan niet worden teruggedraaid.
 */
return new class extends Migration
{
    public function up(): void
    {
        $albumModel = 'App\\Models\\Album';

        if (Schema::hasTable('media')) {
            DB::table('media')->where('model_type', $albumModel)->delete();
        }

        if (Schema::hasTable('taggables')) {
            DB::table('taggables')->where('taggable_type', $albumModel)->delete();
        }

        $permissionIds = DB::table('permissions')
            ->whereIn('name', ['create:album', 'view:album', 'update:album', 'delete:album'])
            ->pluck('id');
        DB::table('role_has_permissions')->whereIn('permission_id', $permissionIds)->delete();
        DB::table('model_has_permissions')->whereIn('permission_id', $permissionIds)->delete();
        DB::table('permissions')->whereIn('id', $permissionIds)->delete();

        Schema::dropIfExists('albums');

        app()['cache']->forget(config('permission.cache.key'));
    }

    public function down(): void
    {
        // Niet terug te draaien: de albums zijn verwijderd.
    }
};
