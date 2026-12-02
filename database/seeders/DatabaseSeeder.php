<?php

namespace Database\Seeders;

use App\Models\Option;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Option::factory()->count(15)->create();
    }
}