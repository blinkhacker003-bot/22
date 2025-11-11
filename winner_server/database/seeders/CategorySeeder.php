<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categories')->insert([
            'id' => '1',
            'odd' => '80',
            'name' => '2D',
        ]);
        DB::table('categories')->insert([
            'id' => '2',
            'odd' => '100',
            'name' => '3D',
        ]);
        DB::table('categories')->insert([
            'id' => '3',
            'odd' => '80',
            'name' => 'Crypto 2D',
        ]);
    }
}
