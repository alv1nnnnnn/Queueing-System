<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Service::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert services with name and code
        $services = [
            ['name' => 'Billing', 'code' => 'BILL'],
            ['name' => 'Customer Support', 'code' => 'SUPPORT'],
            ['name' => 'Technical Help', 'code' => 'TECHHELP'],
            ['name' => 'Consultation', 'code' => 'CONSULT'],
        ];

        foreach ($services as $service) {
            Service::create([
                'name' => $service['name'],
                'code' => $service['code'],
            ]);
        }
    }
}
