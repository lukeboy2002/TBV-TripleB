<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * De blog is van de site gehaald (dec 2026). Deze migratie ruimt de tabellen en de
 * bijbehorende tags en rechten op. Kan niet worden teruggedraaid: de berichten zijn dan weg.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('taggables')) {
            DB::table('taggables')->whereIn('taggable_type', ['post', 'App\\Models\\Post'])->delete();
        }

        if (Schema::hasTable('permissions')) {
            $ids = DB::table('permissions')
                ->whereIn('name', ['create:category', 'view:category', 'update:category', 'delete:category', 'create:post', 'view:post', 'update:post', 'delete:post'])
                ->pluck('id');

            DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
            DB::table('model_has_permissions')->whereIn('permission_id', $ids)->delete();
            DB::table('permissions')->whereIn('id', $ids)->delete();
        }

        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('likes');
        Schema::dropIfExists('comments');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('categories');
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Niet terug te draaien: de blog is verwijderd.
    }
};
