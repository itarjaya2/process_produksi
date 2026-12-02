<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProcessNameSeeder extends Seeder
{
    public function run(): void
    {
        $processes = [
            ['prodev_id' => 260604, 'process_name' => 'PRINT', 'urutan' => 1],
            ['prodev_id' => 260604, 'process_name' => 'LAMINATION', 'urutan' => 2],
            ['prodev_id' => 260604, 'process_name' => 'DIECUT', 'urutan' => 3],
            ['prodev_id' => 260604, 'process_name' => 'GLUE', 'urutan' => 4],
            ['prodev_id' => 260631, 'process_name' => 'PRINT', 'urutan' => 1],
            ['prodev_id' => 260631, 'process_name' => 'HOCK', 'urutan' => 2],
            ['prodev_id' => 260631, 'process_name' => 'LAMINASI', 'urutan' => 3],
            ['prodev_id' => 260631, 'process_name' => 'DIECUT', 'urutan' => 4],
            ['prodev_id' => 260631, 'process_name' => 'GLUE', 'urutan' => 5],
            ['prodev_id' => 260632, 'process_name' => 'PRINT', 'urutan' => 1],
            ['prodev_id' => 260632, 'process_name' => 'HOCK', 'urutan' => 2],
            ['prodev_id' => 260632, 'process_name' => 'LAMINASI', 'urutan' => 3],
            ['prodev_id' => 260632, 'process_name' => 'DIECUT', 'urutan' => 4],
            ['prodev_id' => 260632, 'process_name' => 'GLUE', 'urutan' => 5],
            ['prodev_id' => 260639, 'process_name' => 'DIECUT', 'urutan' => 0],
        ];

        foreach ($processes as $process) {
            DB::table('process_names')->updateOrInsert(
                [
                    'prodev_id' => $process['prodev_id'],
                    'urutan' => $process['urutan'],
                ],
                [
                    'process_name' => $process['process_name'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
