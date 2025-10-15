<?php

namespace Modules\AccessManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\HRManagement\Entities\Department;
use Illuminate\Support\Str;

class DepartmentSeedeerTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        DB::table('departments')->truncate();

        // --- NIVEAU 1 ---
        $assemblee = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'AGA',
            'description' => 'Organe décisionnel suprême, définit les orientations stratégiques.',
            'name' => 'Assemblée Générale des Associés',
        ]);

        // --- NIVEAU 2 ---
        $president = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'PDG',
            'name' => 'Président',
            'description' => 'Met en œuvre les décisions de l’AG, supervise les directions, représente légalement la société. ',
            'parent_id' => $assemblee,
        ]);

        // --- NIVEAU 3 ---
        $assistant = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'AD',
            'name' => 'Assistant de Direction',
            'description' => 'Appuie le Président, gère la caisse, coordonne avec toutes les directions.',
            'parent_id' => $president,
        ]);

        $cmet = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'CMET',
            'name' => 'CMET',
            'parent_id' => $president,
        ]);

        // --- DIRECTIONS PRINCIPALES ---
        $directionPerformance = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'DPS',
            'name' => 'Direction Performance & Ressource stratégique',
            'parent_id' => $president,
        ]);

        $directionTechnique = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'DOT',
            'name' => 'Direction des Opérations Technique',
            'parent_id' => $president,
        ]);

        $directionMarketing = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'DOR',
            'name' => 'Direction Marketing Recherche & Développement',
            'parent_id' => $president,
        ]);

        // --- DÉPARTEMENTS SOUS DIRECTION PERFORMANCE ---
        $polePerformance = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'PPF',
            'name' => 'Pôle Performance Financier & Pilotage',
            'description' => 'Stratégie financière et Pilotage des ressources',
            'parent_id' => $directionPerformance,
        ]);

        $poleRessources = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'PRSI',
            'name' => 'Pôle Ressources & Services Internes',
            'description' => 'Valorisation du CH et services supports',
            'parent_id' => $directionPerformance,
        ]);

        $logistique = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'LOG',
            'name' => 'Logistique',
            'parent_id' => $poleRessources,
        ]);

        // --- DÉPARTEMENTS SOUS DIRECTION TECHNIQUE ---
        $poleEtude = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'PEI',
            'name' => 'Pôle Étude & Ingénierie',
            'description' => 'Conception technique des projets',
            'parent_id' => $directionTechnique,
        ]);

        $poleRealisation = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'PRSPQHSE',
            'name' => 'Pôle Réalisation, Suivi de Projet & QHSE',
            'description' => 'Mise en œuvre opérationnelle, Culture qualité & sécurité',
            'parent_id' => $directionTechnique,
        ]);

        // --- DÉPARTEMENTS SOUS DIRECTION MARKETING ---
        $poleInnovation = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'PIPD',
            'name' => 'Pôle Innovation & Développement',
            'description' => 'Recherche & développement, Veille & partenariats',
            'parent_id' => $directionMarketing,
        ]);

        $poleMarketing = DB::table('departments')->insertGetId([
            'uuid' => Str::uuid(),
            'code' => 'PMSO',
            'name' => 'Pôle Marketing Stratégie & Opérationnel',
            'description' => 'Positionnement & communication',
            'parent_id' => $directionMarketing,
        ]);
    }
}
