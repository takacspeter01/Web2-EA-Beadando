<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Gep;
use App\Models\Oprendszer;
use App\Models\Processzor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportTxtSeeder extends Seeder
{
    public function run(): void
    {
        // === 1. Oprendszerek (oprendszer.txt) ===
        $opFile = database_path('data/oprendszer.txt');
        if (file_exists($opFile)) {
            $rows = file($opFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            // id\tnev
            foreach (array_slice($rows, 1) as $line) {
                [$id, $nev] = explode("\t", $line);

                DB::table('oprendszer')->updateOrInsert(
                    ['id' => (int)$id],
                    ['nev' => trim($nev)]
                );
            }
        }

        // === 2. Processzorok (processzor.txt) ===
        $procFile = database_path('data/processzor.txt');
        if (file_exists($procFile)) {
            $rows = file($procFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            // id\tgyarto\ttipus
            foreach (array_slice($rows, 1) as $line) {
                [$id, $gyarto, $tipus] = explode("\t", $line);

                DB::table('processzor')->updateOrInsert(
                    ['id' => (int)$id],
                    [
                        'gyarto' => trim($gyarto),
                        'tipus'  => trim($tipus),
                    ]
                );
            }
        }

        // === 3. Gépek (gep.txt) ===
        $gepFile = database_path('data/gep.txt');
        if (file_exists($gepFile)) {
            $rows = file($gepFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            // gyarto\ttipus\tkijelzo\tmemoria\tmerevlemez\tvideovezerlo\tar\tprocesszorid\toprendszerid\tdb
            // Mivel itt nincs külön id oszlop a txt-ben, használhatunk updateOrInsert-et a gyarto + tipus alapján, vagy simán insert-et
            foreach (array_slice($rows, 1) as $line) {
                [$gyarto, $tipus, $kijelzo, $memoria, $merevlemez, $videovezerlo, $ar, $processzorid, $oprendszerid, $db] = explode("\t", $line);

                DB::table('gep')->updateOrInsert(
                    [
                        'gyarto' => trim($gyarto),
                        'tipus'  => trim($tipus),
                    ],
                    [
                        'kijelzo'      => str_replace(',', '.', $kijelzo), // Ha vessző van a tizedesjegyben
                        'memoria'      => (int)$memoria,
                        'merevlemez'   => (int)$merevlemez,
                        'videovezerlo' => trim($videovezerlo),
                        'ar'           => (int)$ar,
                        'processzorid' => (int)$processzorid,
                        'oprendszerid' => (int)$oprendszerid,
                        'db'           => (int)$db,
                    ]
                );
            }
        }
    }
}