<?php

namespace Database\Seeders;

use App\Models\Catalogue;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CatalogueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name_ar' => 'صنف 1',  'name_en' => 'catalogue 1',  'descreption' => null,              'rate' => 1],
            ['name_ar' => 'صنف 2',  'name_en' => 'catalogue 2',  'descreption' => null,              'rate' => 4],
            ['name_ar' => 'صنف 3',  'name_en' => 'catalogue 3',  'descreption' => null,              'rate' => 3],
            ['name_ar' => 'صنف 4',  'name_en' => 'catalogue 4',  'descreption' => 'descreption 4',   'rate' => 1],
            ['name_ar' => 'صنف 5',  'name_en' => 'catalogue 5',  'descreption' => null,              'rate' => 1],
            ['name_ar' => 'صنف 6',  'name_en' => 'catalogue 6',  'descreption' => null,              'rate' => 2],
            ['name_ar' => 'صنف 7',  'name_en' => 'catalogue 7',  'descreption' => null,              'rate' => 1],
            ['name_ar' => 'صنف 8',  'name_en' => 'catalogue 8',  'descreption' => null,              'rate' => 5],
            ['name_ar' => 'صنف 9',  'name_en' => 'catalogue 9',  'descreption' => null,              'rate' => 1],
            ['name_ar' => 'صنف 10', 'name_en' => 'catalogue 10', 'descreption' => null,              'rate' => 2]

        ];
        Catalogue::insert($data);
        $this->command->info('The data add successfully');
    }
}
