<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Readings;

class TruncateReadingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Readings::truncate();
    }
}