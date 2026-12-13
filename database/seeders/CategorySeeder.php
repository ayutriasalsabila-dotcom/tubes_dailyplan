<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Studi', '#f28b50'], ['Pekerjaan', '#6687b8'], ['Pribadi', '#65a58b'], ['Lainnya', '#9b83b8']] as [$name, $color]) {
            Category::firstOrCreate(['name' => $name], ['color' => $color]);
        }
    }
}
