<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Colonnes à indexer par table.
     * (Ajoutées d'après ta migration d'origine)
     */
    private array $map = [
        'clients' => [
            'uuid','last_name','first_name','email','phone1','phone2','address',
            'type_client','ifu','rccm','country','category','created_by','created_at',
        ],
        'prospectings' => [
            'uuid','prospect_date','client_type','company_name','company_ifu','company_phone',
            'company_email','company_address','created_by','created_at',
        ],
        'segments' => ['uuid','title','status','created_by','created_at'],
        'appointments' => ['uuid','prospecting_id','subject','status','created_by','created_at'],
        'client_messages' => ['uuid','object','is_published','segment_id','created_by','created_at'],
        'banners' => ['uuid','title','type','location','status','created_by','created_at'],
        'testimonials' => ['uuid','title','last_name','first_name','enterprise','created_by','created_at'],
        'tickets' => ['uuid','reference','priority','department_id','object','created_by','created_at'],
        'contents' => ['uuid','type','title','created_by','created_at'],
    ];

    /**
     * Génère un nom d’index stable (et court pour MySQL).
     */
    private function idxName(string $table, string $column): string
    {
        // 64 caractères max pour MySQL ; on coupe proprement si besoin.
        $name = "idx_{$table}_{$column}";
        return substr($name, 0, 62); // garde une marge de sécurité
    }

    public function up(): void
    {
        $created = []; // [[table, indexName], ...]

        try {
            foreach ($this->map as $table => $columns) {
                foreach ($columns as $col) {
                    $indexName = $this->idxName($table, $col);

                    Schema::table($table, function (Blueprint $t) use ($col, $indexName) {
                        $t->index($col, $indexName);
                    });

                    $created[] = [$table, $indexName];
                }
            }
        } catch (\Throwable $e) {
            // Rollback compensatoire en ordre inverse
            foreach (array_reverse($created) as [$table, $indexName]) {
                try {
                    Schema::table($table, function (Blueprint $t) use ($indexName) {
                        $t->dropIndex($indexName);
                    });
                } catch (\Throwable $ignored) {
                    // on poursuit le nettoyage même si un drop échoue
                }
            }
            throw $e; // marque la migration en échec
        }
    }

    public function down(): void
    {
        foreach ($this->map as $table => $columns) {
            foreach ($columns as $col) {
                $indexName = $this->idxName($table, $col);
                try {
                    Schema::table($table, function (Blueprint $t) use ($indexName) {
                        $t->dropIndex($indexName);
                    });
                } catch (\Throwable $ignored) {
                    // idempotent : si l’index n’existe pas, on ignore
                }
            }
        }
    }
};
