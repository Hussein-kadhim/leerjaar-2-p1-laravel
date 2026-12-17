<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        DB::unprepared(file_get_contents(database_path('migrations/Database_jamin.sql')));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        DB::statement('DROP TABLE IF EXISTS ProductPerAllergeen');
        DB::statement('DROP TABLE IF EXISTS ProductPerLeverancier');
        DB::statement('DROP TABLE IF EXISTS Magazijn');
        DB::statement('DROP TABLE IF EXISTS Leverancier');
        DB::statement('DROP TABLE IF EXISTS Contact');
        DB::statement('DROP TABLE IF EXISTS Product');
        DB::statement('DROP TABLE IF EXISTS Allergeen');
        DB::statement('DROP PROCEDURE IF EXISTS spGetLeveranciersOverzicht');
        DB::statement('DROP PROCEDURE IF EXISTS spGetLeverancierById');
        DB::statement('DROP PROCEDURE IF EXISTS spGetGeleverdeProductenByLeverancierId');
        DB::statement('DROP PROCEDURE IF EXISTS spGetProductLeveringDetails');
        DB::statement('DROP PROCEDURE IF EXISTS spVoegProductLeveringToe');
        DB::statement('DROP PROCEDURE IF EXISTS spGetLeveranciersOverzichtPaginated');
        DB::statement('DROP PROCEDURE IF EXISTS spGetLeverancierDetailsById');
        DB::statement('DROP PROCEDURE IF EXISTS spWijzigLeverancier');
        DB::statement('DROP PROCEDURE IF EXISTS spGetProductAllergenenOverzicht');
        DB::statement('DROP PROCEDURE IF EXISTS spCountProductAllergenenOverzicht');
        DB::statement('DROP PROCEDURE IF EXISTS spGetLeverancierDetailsByProductId');
        DB::statement('DROP PROCEDURE IF EXISTS spGetGeleverdeProductenOverzicht');
        DB::statement('DROP PROCEDURE IF EXISTS spCountGeleverdeProductenOverzicht');
        DB::statement('DROP PROCEDURE IF EXISTS spGetSpecificatieGeleverdProduct');

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};
