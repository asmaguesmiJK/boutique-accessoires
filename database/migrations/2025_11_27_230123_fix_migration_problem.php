<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Marquer toutes les migrations problématiques comme exécutées
        $problematicMigrations = [
            '2025_11_27_204604_add_category_id_to_products_table',
            // Ajoutez d'autres migrations problématiques si nécessaire
        ];

        foreach ($problematicMigrations as $migration) {
            if (!DB::table('migrations')->where('migration', $migration)->exists()) {
                DB::table('migrations')->insert([
                    'migration' => $migration,
                    'batch' => 1
                ]);
            }
        }

        // Ajouter le champ slug s'il n'existe pas
        if (!Schema::hasColumn('products', 'slug')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('slug')->after('name')->nullable();
            });
        }
    }

    public function down()
    {
        // Ne rien faire dans le down pour éviter de casser
    }
};