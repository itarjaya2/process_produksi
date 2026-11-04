<?php

namespace Database\Seeders;

use App\Models\OffboardingTask;
use Illuminate\Database\Seeder;
use RuntimeException;

class OffboardingTaskSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('OffboardingTaskSeeder hanya boleh dijalankan di environment non-production.');
        }

        foreach ([
            'Serah terima pekerjaan dan dokumen',
            'Pengembalian aset perusahaan',
            'Penutupan akses dan akun kerja',
            'Penyelesaian kasbon, pinjaman, atau klaim',
            'Exit interview',
            'Pemeriksaan administrasi dan hak akhir',
        ] as $namaTask) {
            OffboardingTask::query()->firstOrCreate(
                ['nama_task' => $namaTask],
                ['is_active' => true]
            );
        }
    }
}
