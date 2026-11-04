<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\NewLembur;
use App\Models\NewLemburDetail;
use Carbon\Carbon;
use Faker\Factory;
use Illuminate\Database\Seeder;
use RuntimeException;

class NewLemburSeeder extends Seeder
{
    /**
     * Jumlah karyawan non staff yang dibuatkan data lembur.
     */
    private const EMPLOYEE_COUNT = 30;

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('NewLemburSeeder hanya boleh dijalankan di environment non-production.');
        }

        $employees = Karyawan::query()->orderBy('id')->limit(self::EMPLOYEE_COUNT)->get();

        if ($employees->isEmpty()) {
            throw new RuntimeException('Seeder membutuhkan minimal 1 record pada tabel karyawans.');
        }

        $faker = Factory::create('id_ID');
        $faker->seed(20261101);

        $statuses = ['Waiting', 'Waiting List', 'Approve', 'Revisi', 'Declined'];
        $units = ['PCS', 'UNIT', 'SET', 'BOX', 'ROLL'];
        $pekerjaans = [
            'Perbaikan mesin line 2',
            'Pengecekan kualitas produk',
            'Packing produk jadi',
            'Sortir bahan baku',
            'Pemeliharaan mesin',
            'Stock opname gudang',
        ];
        $hasils = ['Selesai', 'Selesai sebagian', 'Dikerjakan'];
        $pemberis = ['Budi Santoso', 'Andi Wijaya', 'Rina Marlina', 'Dedi Kurniawan', 'Siti Aminah'];

        $seeded = 0;

        // Hari Minggu & hari biasa yang dipakai agar kategori L1/L2/LM/S4 terpicu.
        $sundays = ['2026-10-04', '2026-10-11', '2026-10-18', '2026-10-25', '2026-11-01'];
        $weekdays = [
            '2026-10-05', '2026-10-06', '2026-10-07', '2026-10-08', '2026-10-09',
            '2026-10-12', '2026-10-13', '2026-10-14', '2026-10-15', '2026-10-16',
        ];

        foreach ($employees as $index => $employee) {
            $mode = $index % 6;

            $tglLembur = match ($mode) {
                0, 3 => $sundays[$index % count($sundays)],
                default => $weekdays[$index % count($weekdays)],
            };

            $jamMulai = match ($mode) {
                1 => '15:00', // longshift siang
                4, 5 => '20:00', // lembur malam
                default => $faker->randomElement(['17:00', '17:30', '18:00']),
            };

            $durasiJam = match ($mode) {
                0 => 7, // Minggu tepat 7 jam -> LM
                1 => 7, // hari biasa tepat 7 jam -> S4
                2 => $faker->numberBetween(2, 4), // hari biasa < 7 jam -> L1
                3 => $faker->numberBetween(3, 5), // Minggu < 7 jam -> L1 (x2)
                4 => 7, // hari biasa 7 jam dengan istirahat 30 -> L1
                5 => 7, // malam tepat 7 jam -> S4
            };

            $istirahat = match ($mode) {
                4 => 30,
                2 => $faker->randomElement([0, 30, 45]),
                default => 0,
            };

            // Idempotent: lewati jika karyawan sudah punya lembur di tanggal yang sama.
            $exists = NewLemburDetail::query()
                ->where('namakaryawan', $employee->nama)
                ->whereHas('header', fn ($query) => $query->whereDate('tgllembur', $tglLembur))
                ->exists();

            if ($exists) {
                continue;
            }

            $mulai = Carbon::parse($tglLembur.' '.$jamMulai);
            $berakhir = (clone $mulai)->addHours($durasiJam);

            $minutes = max(0, $mulai->diffInMinutes($berakhir) - $istirahat);
            $totaljam = sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);

            $header = NewLembur::create(['tgllembur' => $tglLembur]);

            NewLemburDetail::create([
                'new_lembur_id' => $header->id,
                'npk' => $employee->npk,
                'departemen' => $employee->departement,
                'namakaryawan' => $employee->nama,
                'jabatan' => $employee->jabatan,
                'mulai' => $mulai,
                'istirahat' => (string) $istirahat,
                'berakhir' => $berakhir,
                'totaljam' => $totaljam,
                'pekerjaan' => $faker->randomElement($pekerjaans),
                'keteranganpekerjaan' => $faker->sentence(6),
                'hasillembur' => $faker->randomElement($hasils),
                'pemberiperintah' => $faker->randomElement($pemberis),
                'unit' => $faker->randomElement($units),
                'status' => $faker->randomElement($statuses),
            ]);

            $seeded++;
        }

        $this->command->info("NewLemburSeeder: {$seeded} pengajuan lembur non staff berhasil dibuat.");
    }
}
