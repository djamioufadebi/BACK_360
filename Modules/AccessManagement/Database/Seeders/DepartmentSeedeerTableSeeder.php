<?php

namespace Modules\AccessManagement\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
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

        // Direction Générale
        $departmentGeneral = Department::firstOrCreate([
            'name' => 'Direction Générale',
            'uuid' => Str::uuid()->toString(),
            'description' => 'Direction Générale',
            'code' => 'DG',
            'responsible_id' => null,
            'parent_id' => null,
        ]);

        // Direction des ressources humaines
        $departmentHumanResources = Department::firstOrCreate([
            'name' => 'Direction des ressources humaines',
            'uuid' => Str::uuid()->toString(),
            'description' => 'Direction des ressources humaines',
            'code' => 'DRH',
            'responsible_id' => null,
            'parent_id' => $departmentGeneral->id,
        ]);

        // Direction des finances et comptabilité
        $departmentFinanceAndAccounting = Department::firstOrCreate([
            'name' => 'Direction des finances et comptabilité',
            'uuid' => Str::uuid()->toString(),
            'description' => 'Direction des finances et comptabilité',
            'code' => 'DFC',
            'responsible_id' => null,
            'parent_id' => $departmentGeneral->id,
        ]);

        // Direction des services et transports
        $departmentServicesAndTransport = Department::firstOrCreate([
            'name' => 'Direction des services et transports',
            'uuid' => Str::uuid()->toString(),
            'description' => 'Direction des services et transports',
            'code' => 'DST',
            'responsible_id' => null,
            'parent_id' => $departmentGeneral->id,
        ]);

        // Direction des services techniques et information
        $departmentTechnicalAndInformationServices = Department::firstOrCreate([
            'name' => 'Direction des services techniques et information',
            'uuid' => Str::uuid()->toString(),
            'description' => 'Direction des services techniques et information',
            'code' => 'DSTI',
            'responsible_id' => null,
            'parent_id' => $departmentGeneral->id,
        ]);

        // Direction des services de communication
        $departmentCommunicationServices = Department::firstOrCreate([
            'name' => 'Direction des services de communication',
            'uuid' => Str::uuid()->toString(),
            'description' => 'Direction des services de communication',
            'code' => 'DSC',
            'responsible_id' => null,
            'parent_id' => $departmentTechnicalAndInformationServices->id,
        ]);
       
    }
}
