<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::create(['company_name' => 'TNG']);
        Company::create(['company_name' => 'ABC株式会社']);
        Company::create(['company_name' => 'XYZ商事']);
        Company::create(['company_name' => 'テックコーポレーション']);
        Company::create(['company_name' => 'グローバル商社']);
    }
}








