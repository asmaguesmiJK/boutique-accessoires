<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Vérifier si la colonne slug existe déjà, sinon l'ajouter
        if (!Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('slug')->after('name')->nullable();
            });
        }

        // Marquer la migration problématique comme exécutée
        DB::table('migrations')->where('migration', '2025_11_27_204604_add_category_id_to_products_table')->update(['batch' => 1]);
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};