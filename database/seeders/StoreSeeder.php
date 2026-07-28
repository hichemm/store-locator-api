<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Company;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::all();

        // Créer 50 stores
        Store::factory()->count(50)->create()->each(function ($store) use ($companies) {
            $store->company_id = $companies->random()->id;
            $store->save();
        });
    }
}
