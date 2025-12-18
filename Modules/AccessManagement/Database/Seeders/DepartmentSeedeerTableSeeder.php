<?php

namespace Modules\AccessManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\HRManagement\Entities\Department; // Assurez-vous que ce chemin est correct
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

        // --- NIVEAU 1 ---
        $assemblee = Department::updateOrCreate(
            ['code' => 'AGA'], // On cherche par le Code
            [
                'uuid' => Str::uuid(), // Note : Si l'entrée existe, l'UUID sera mis à jour.
                'name' => 'Assemblée Générale des Associés',
                'description' => 'Organe décisionnel suprême, définit les orientations stratégiques.',
                'parent_id' => null,
            ]
        );

        // --- NIVEAU 2 ---
        $president = Department::updateOrCreate(
            ['code' => 'PDG'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Président',
                'description' => 'Met en œuvre les décisions de l’AG, supervise les directions, représente légalement la société. ',
                'parent_id' => $assemblee->id, // Liaison avec l'ID de l'objet récupéré
            ]
        );

        // --- NIVEAU 3 ---
        $assistant = Department::updateOrCreate(
            ['code' => 'AD'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Assistant de Direction',
                'description' => 'Appuie le Président, gère la caisse, coordonne avec toutes les directions.',
                'parent_id' => $president->id,
            ]
        );

        $cmet = Department::updateOrCreate(
            ['code' => 'CMET'],
            [
                'uuid' => Str::uuid(),
                'name' => 'CMET',
                'parent_id' => $president->id,
            ]
        );

        // --- DIRECTIONS PRINCIPALES ---
        $directionPerformance = Department::updateOrCreate(
            ['code' => 'DPS'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Direction Performance & Ressource stratégique',
                'parent_id' => $president->id,
            ]
        );

        $directionTechnique = Department::updateOrCreate(
            ['code' => 'DOT'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Direction des Opérations Technique',
                'parent_id' => $president->id,
            ]
        );

        $directionMarketing = Department::updateOrCreate(
            ['code' => 'DOR'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Direction Marketing Recherche & Développement',
                'parent_id' => $president->id,
            ]
        );

        // --- DÉPARTEMENTS SOUS DIRECTION PERFORMANCE ---
        $polePerformance = Department::updateOrCreate(
            ['code' => 'PPF'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Pôle Performance Financier & Pilotage',
                'description' => 'Stratégie financière et Pilotage des ressources',
                'parent_id' => $directionPerformance->id,
            ]
        );

        $poleRessources = Department::updateOrCreate(
            ['code' => 'PRSI'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Pôle Ressources & Services Internes',
                'description' => 'Valorisation du CH et services supports',
                'parent_id' => $directionPerformance->id,
            ]
        );

        $logistique = Department::updateOrCreate(
            ['code' => 'LOG'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Logistique',
                'parent_id' => $poleRessources->id,
            ]
        );

        // --- DÉPARTEMENTS SOUS DIRECTION TECHNIQUE ---
        $poleEtude = Department::updateOrCreate(
            ['code' => 'PEI'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Pôle Étude & Ingénierie',
                'description' => 'Conception technique des projets',
                'parent_id' => $directionTechnique->id,
            ]
        );

        $poleRealisation = Department::updateOrCreate(
            ['code' => 'PRSPQHSE'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Pôle Réalisation, Suivi de Projet & QHSE',
                'description' => 'Mise en œuvre opérationnelle, Culture qualité & sécurité',
                'parent_id' => $directionTechnique->id,
            ]
        );

        // --- DÉPARTEMENTS SOUS DIRECTION MARKETING ---
        $poleInnovation = Department::updateOrCreate(
            ['code' => 'PIPD'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Pôle Innovation & Développement',
                'description' => 'Recherche & développement, Veille & partenariats',
                'parent_id' => $directionMarketing->id,
            ]
        );

        $poleMarketing = Department::updateOrCreate(
            ['code' => 'PMSO'],
            [
                'uuid' => Str::uuid(),
                'name' => 'Pôle Marketing Stratégie & Opérationnel',
                'description' => 'Positionnement & communication',
                'parent_id' => $directionMarketing->id,
            ]
        );
    }
}