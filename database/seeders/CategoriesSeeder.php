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
            ['branch_id' =>1,'name' => 'Hematology'],
            ['branch_id' =>1,'name' => 'Biochemical'],
            ['branch_id' =>1,'name' => 'Electrolytes'],
            ['branch_id' =>1,'name' => 'Serology'],
            ['branch_id' =>1,'name' => 'Urine'],
            ['branch_id' =>1,'name' => 'Stool'],
            ['branch_id' =>1,'name' => 'Gram Stain'],
            ['branch_id' =>1,'name' => 'Hormone Analysis & Others'],
            ['branch_id' =>1,'name' => 'Orthopantomogram (OPG)'],
            ['branch_id' =>1,'name' => 'X-Ray DR/CR Contrasol'],
            ['branch_id' =>1,'name' => 'Ultra Sonogram'],
            ['branch_id' =>1,'name' => 'Cardiac'],
            ['branch_id' =>1,'name' => 'Video Endoscopy'],
        ];

        \DB::table('categories')->insert($categories);
    }
}
