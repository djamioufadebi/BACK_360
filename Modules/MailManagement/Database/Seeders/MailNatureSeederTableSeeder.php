<?php

namespace Modules\MailManagement\Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\MailManagement\Entities\MailNature;

class MailNatureSeederTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Même structure que précédemment, adaptée à "mail_natures"
        $tree = [
            [
                'code' => '01',
                'name' => 'Correspondances',
                'children' => [
                    'Abonnements - documentations- archives',
                    'Convocation',
                    'Demande Multi-Objet',
                    'Demande de RDV',
                    'Demande de documents',
                    'Demande de fournitures et matériels',
                    'Demande de renseignements',
                    'Demande mise à jours de fichiers',
                    'Installation provisoire dans un équipement ville',
                    'Invitation',
                    'Rapport - Compte-rendu - Bilan',
                    'Réservation d\'un local communal et scolaire',
                ]
            ],
            ['code' => '02', 'name' => 'Cabinet', 'children' => [
                'Communication',
                'Politiques',
                'Pétition',
                'Relations et solidarité internationale',
                'Remerciements et félicitations',
                'Suggestions',
                'Sécurité',
            ]],
            [
                'code' => '03',
                'name' => 'Education',
                'children' => [
                    'culture',
                    'Demande scolaire hors inscription et dérogation',
                    'Jeunesse',
                    'Lycées et collèges',
                    'Parentalité',
                    'Petite Enfance',
                    'Sport',
                    'Education nationale',
                ]
            ],
            ['code' => '04', 'name' => 'Finances', 
            'children' => [
                'Contestation financière',
                'contrat de prêt',
                'Facture ou avoir',
                'Garantie d\'emprunt',
                'Paiement',
                'Proposition financière',
                'Quotidien Familial',
                'Subvention',
            ]],
            ['code' => '05', 'name' => 'Juridique', 
            'children' => [
                'Hospitalisation d\'office',
                'Mise en demeure',
                'Plainte',
                'Recours contentieux',
                'Recours grâcieux et réclamations',
            ]],
            ['code' => '06', 'name' => 'Population', 
            'children' => [
                'Demande d\'Etat civil',
                'Débits de boisson',
                'Marché',
                'Médaille du travail',
                'Stationnement taxi',
                'Vente au déballage',
                'Élections',
                'Étrangers',
            ]],
            ['code' => '07', 'name' => 'Ressources Humaines', 
            'children' => [
                'Arrêts de travail et maladie',
                'Assurance du personnel',
                'Candidature',
                'Carrière',
                'Conditions de travail santé',
                'Congés exceptionnels et concours',
                'Formation',
                'Instances RH',
                'Retraite',
                'Stage',
                'Syndicats',
            ]],
            ['code' => '08', 'name' => 'Social', 
            'children' => [
                'Aide Financière',
                'Aide à domicile',
                'Animations retraités',
                'Domiciliation',
                'Dossier de logement',
                'Expulsion',
                'Foyer',
                'Obligation alimentaire',
                'RSA',
                'Scolarisation à domicile',
            ]],
            ['code' => '09', 'name' => 'Technique', 
            'children' => [
                'Aire d\'accueil des gens du voyage',
                'Assainissement',
                'Assurance et sinistre',
                'Autorisation d\'occupation du domaine public',
                'Contrat et convention hors marchés publics',
                'Détention des chiens dangereux',
                'Espaces verts - Environnement - Développement durable',
                'Hygiène et Salubrité',
                'Marchés publics',
                'Mobiliers urbains',
                'NTIC',
                'Opération d\'aménagement',
                'Patrimoine',
                'Problème de voisinage',
                'Propreté',
                'Stationnement et circulation',
                'Transports',
                'Travaux',
            ]],
            ['code' => '10', 'name' => 'Urbanisme', 
            'children' => [
                'Alignement',
                'Avis d\'urbanisme',
                'Commerces',
                'Numérotation',
            ]],
            ['code' => '11', 'name' => 'Silence vaut acceptation', 
            'children' => [
                'Autorisation de buvette',
                'Cimetière',
                'Demande de dérogation scolaire',
                'Inscription toutes petites sections',
                'Inscription à la cantine et activités périscolaires',
                'Travaux ERP',
            ]],
            ['code' => '12', 'name' => 'Formulaires', 
            'children' => [
                    'Appel téléphonique',
                    'Courriel importé',
                    'Demande intervention voirie',
                ]
            ],
        ];

        $pos = 0;
        foreach ($tree as $cat) {
            $parent = MailNature::updateOrCreate(
                [
                    'uuid' => (string) Str::uuid(),
                    'parent_id' => null,
                    'code' => $cat['code'],
                    'name' => $cat['name'],
                    'description' => '',
                    'default_sla_hours' => 24,
                    'is_active' => true,
                    'position' => $pos++,
                ]
            );

            $i = 0;
            foreach ($cat['children'] as $childName) {
                MailNature::updateOrCreate(
                    [
                        'uuid' => (string) Str::uuid(),
                        'parent_id' => $parent->id,
                        'code' => $parent->code . '-' . str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT),
                        'name' => $childName,
                        'description' => '',
                        'default_sla_hours' => 24,
                        'is_active' => true,
                        'position' => $i++,
                    ]
                );
            }
        }
    }
}
