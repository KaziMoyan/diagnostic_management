<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            ['name' => 'Hematology'],
            ['name' => 'Biochemical'],
            ['name' => 'Electrolytes'],
            ['name' => 'Serology'],
            ['name' => 'Urine'],
            ['name' => 'Stool'],
            ['name' => 'Gram Stain'],
            ['name' => 'Hormone Analysis & Others'],
            ['name' => 'Orthopantomogram (OPG)'],
            ['name' => 'X-Ray DR/CR Contrasol'],
            ['name' => 'Ultra Sonogram'],
            ['name' => 'Cardiac'],
            ['name' => 'Video Endoscopy'],
        ];

        \DB::table('categories')->insert($categories);
    }
}
