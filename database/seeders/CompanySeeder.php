<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            ['name' => 'McDonalds'],
            ['name' => 'Quick'],
            ['name' => 'Lunch'],
            ['name' => 'Pizza Hut'],
        ];

        foreach ($companies as $company) {
            Company::firstOrCreate($company);
        }
    }
}
