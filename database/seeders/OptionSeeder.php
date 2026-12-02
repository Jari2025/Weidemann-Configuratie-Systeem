<?php

namespace Database\Seeders;

use App\Models\Option;
use Illuminate\Database\Seeder;

class OptionSeeder extends Seeder
{
    public function run(): void
    {
        Option::factory()->extraOption()->count(10)->create();
        Option::factory()->attachment()->count(10)->create();
    }
}