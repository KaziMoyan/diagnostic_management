<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
//            CATEGORY ONE (1)
            ['name' => 'CBC & ESR (Government Price)', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 400],
            ['name' => 'Hemoglobin(HB%)', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 200],
            ['name' => 'TC', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 30, 'price' => 200],
            ['name' => 'DC', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 200],
            ['name' => 'ESR', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 200],
            ['name' => 'TC DC HB% ESR', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 400],
            ['name' => 'Circulating eosinophilS count', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 200],
            ['name' => 'Platelet Count', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 200],
            ['name' => 'Bleeding Time(BT)', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 200],
            ['name' => 'Clotting Time(CT)', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 200],
            ['name' => 'PBF (Peripheral blood film)', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 200],
            ['name' => 'PCV', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 200],
            ['name' => 'MCH', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 30, 'price' => 200],
            ['name' => 'MCHC', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 200],
            ['name' => 'Reticulocyte Count', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 200],
            ['name' => 'Microfilaria', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 30, 'price' => 200],
            ['name' => 'RBC', 'category_id' => 1,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 200],

//            CATEGORY ONE (2)

        ['name' => 'OGTT - 3 Sample', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 600],
        ['name' => 'RBS', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 200],
        ['name' => 'FBS', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 200],
        ['name' => '2 hours after 75 gm. Glucose', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 200],
        ['name' => '2 hours ABF', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 200],
        ['name' => 'Bilirubin - Total', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 400],
        ['name' => 'Bilirubin - Direct/Indirect', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 600],
        ['name' => 'SGPT (ALT)', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 30, 'price' => 400],
        ['name' => 'SGOT (AST)', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 400],
        ['name' => 'Alkaline Phosphatase', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 400],
        ['name' => 'Prothrombin Time', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 800],
        ['name' => 'APTT', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 70, 'price' => 800],
        ['name' => 'Lipid Profile', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 1200],
        ['name' => 'Cholesterol', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 70, 'price' => 400],
        ['name' => 'HDL', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 30, 'price' => 400],
        ['name' => 'LDL', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 400],
        ['name' => 'Triglyceride', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 400],
        ['name' => 'Urea', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 400],
        ['name' => 'LFT(Government Price)', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 1000],
        ['name' => 'Creatinine(Government Price)', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 400],
        ['name' => 'd.Dimer(Government Price)', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 1500],
        ['name' => 'Total Protein', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 800],
        ['name' => 'Albumin', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 600],
        ['name' => 'Globulin', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 30, 'price' => 350],
        ['name' => 'A/G Ratio', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 700],
        ['name' => 'S.Uric-Acid', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 500],
        ['name' => 'S.Calcium', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 70, 'price' => 500],
        ['name' => 'S.Alpha Amylase', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 70, 'price' => 1000],
        ['name' => 'Acid Phosphatase', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 70, 'price' => 1000],
        ['name' => 'CPK', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 1000],
        ['name' => 'CKMD', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 70, 'price' => 1000],
        ['name' => 'LDH', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 1000],
        ['name' => 'Urinary Amylasc', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 60, 'price' => 1000],
        ['name' => 'S.Pro-Calcitonin', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 70, 'price' => 2000],
        ['name' => 'CCR', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 1000],
        ['name' => 's. Laipasc', 'category_id' => 2,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 2000],
//            CATEGORY ONE (3)
        ['name' => 'Electrolytes(Government Price)', 'category_id' => 3,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 1000],
        ['name' => 'Sodium(Na+)', 'category_id' => 3,'branch_id' => 1, 'reefer_fee' => 50, 'price' => 350],
        ['name' => 'Potassium(K+)', 'category_id' => 3,'branch_id' => 1, 'reefer_fee' => 40, 'price' => 350],
        ['name' => 'Chloride(CL+)', 'category_id' => 3,'branch_id' => 1, 'reefer_fee' => 30, 'price' => 350],

//            CATEGORY ONE (4)
        ];

        \DB::table('products')->insert($products);
    }
}
