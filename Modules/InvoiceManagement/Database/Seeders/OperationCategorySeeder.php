<?php

namespace Modules\InvoiceManagement\Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Modules\InvoiceManagement\Entities\OperationCategory;

class OperationCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $operation = OperationCategory::create([
            'uuid' => Str::uuid()->toString(),
            'name' => 'FACTURES',
            'is_an_addition' => true,
        ]);

        Log::info('Catégorie d\'opération FACTURES créée avec succès');
    }
}
