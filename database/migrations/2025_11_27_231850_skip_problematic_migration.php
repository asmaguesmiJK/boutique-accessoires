<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Marquer la migration problématique comme exécutée
        if (!DB::table('migrations')->where('migration', '2025_11_27_204604_add_category_id_to_products_table')->exists()) {
            DB::table('migrations')->insert([
                'migration' => '2025_11_27_204604_add_category_id_to_products_table',
                'batch' => 1
            ]);
        }
        
        // Ajouter aussi la migration pour le slug si elle existe
        if (!DB::table('migrations')->where('migration', '2025_11_27_224211_add_slug_to_products_table')->exists()) {
            DB::table('migrations')->insert([
                'migration' => '2025_11_27_224211_add_slug_to_products_table',
                'batch' => 1
            ]);
        }
    }

    public function down()
    {
        // Ne rien faire
    }
};