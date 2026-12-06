<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pc;

class PcSeeder extends Seeder
{
    public function run(): void
    {
        $pcs = [
            [
                'pc_number' => 'PC-01',
                'name' => 'Komputer 01',
                'status' => 'available',
                'description' => 'Komputer Gaming 01',
            ],
            [
                'pc_number' => 'PC-02',
                'name' => 'Komputer 02',
                'status' => 'available',
                'description' => 'Komputer Gaming 02',
            ],
            [
                'pc_number' => 'PC-03',
                'name' => 'Komputer 03',
                'status' => 'available',
                'description' => 'Komputer Gaming 03',
            ],
            [
                'pc_number' => 'PC-04',
                'name' => 'Komputer 04',
                'status' => 'available',
                'description' => 'Komputer Gaming 04',
            ],
            [
                'pc_number' => 'PC-05',
                'name' => 'Komputer 05',
                'status' => 'available',
                'description' => 'Komputer Gaming 05',
            ],
        ];

        foreach ($pcs as $pc) {
            Pc::firstOrCreate(
                ['pc_number' => $pc['pc_number']],
                $pc
            );
        }
    }
}