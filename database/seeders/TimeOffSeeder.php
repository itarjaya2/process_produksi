<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\Karyawanstaff;
use App\Models\TimeOff;
use Carbon\Carbon;
use Faker\Factory;
use Illuminate\Database\Seeder;
use RuntimeException;

class TimeOffSeeder extends Seeder
{
    private const REQUEST_COUNT = 50;

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('TimeOffSeeder hanya boleh dijalankan di environment non-production.');
        }

        $employees = Karyawan::query()
            ->get(['id'])
            ->map(fn (Karyawan $employee) => [
                'karyawan_id' => $employee->id,
                'karyawanstaff_id' => null,
            ])
            ->concat(
                Karyawanstaff::query()
                    ->get(['id'])
                    ->map(fn (Karyawanstaff $employee) => [
                        'karyawan_id' => null,
                        'karyawanstaff_id' => $employee->id,
                    ])
            )
            ->values()
            ->all();

        if ($employees === []) {
            throw new RuntimeException('TimeOffSeeder membutuhkan minimal 1 karyawan atau karyawan staff.');
        }

        $faker = Factory::create('id_ID');
        $faker->seed(20261113);

        $types = array_keys(TimeOff::JENIS);
        $statuses = array_keys(TimeOff::STATUS);
        $notesByType = [
            'I' => [
                'Mengajukan izin untuk keperluan pribadi',
                'Ada keperluan keluarga',
            ],
            'IK' => [
                'Keperluan keluarga',
                'Mengurus keperluan pribadi',
            ],
            'C' => [
                'Mengajukan cuti',
                'Ada keperluan keluarga',
            ],
            'CK' => [
                'Mengajukan cuti khusus',
                'Ada keperluan keluarga',
            ],
            'S' => [
                'Tidak masuk karena sakit',
                'Sedang dalam masa pemulihan',
            ],
            'SKD' => [
                'Tidak masuk karena sakit dengan keterangan dokter',
                'Melampirkan keterangan dokter',
            ],
            'TELAT' => [
                'Terlambat karena kendala perjalanan',
                'Terlambat karena urusan mendesak',
            ],
            'DL' => [
                'Kunjungan kerja ke lokasi operasional',
                'Melaksanakan tugas di luar kantor',
            ],
        ];

        for ($index = 0; $index < self::REQUEST_COUNT; $index++) {
            $jenis = $types[$index % count($types)];
            $employee = $employees[$index % count($employees)];
            $tanggalMulai = $faker->dateTimeBetween('-90 days', 'today')->format('Y-m-d');
            $singleDay = in_array($jenis, ['IK', 'TELAT'], true);
            $tanggalBerakhir = Carbon::parse($tanggalMulai)
                ->addDays($singleDay ? 0 : $faker->numberBetween(0, 3))
                ->toDateString();
            $halfDayType = $jenis === 'IK'
                ? ($index % 2 === 0 ? 'before_break' : 'after_break')
                : null;
            $keterangan = sprintf(
                '[DATA DEMO TIMEOFF-%02d] %s',
                $index + 1,
                $faker->randomElement($notesByType[$jenis])
            );

            TimeOff::query()->updateOrCreate(
                ['keterangan' => $keterangan],
                [
                    'karyawan_id' => $employee['karyawan_id'],
                    'karyawanstaff_id' => $employee['karyawanstaff_id'],
                    'status' => $statuses[$index % count($statuses)],
                    'jenis' => $jenis,
                    'half_day_type' => $halfDayType,
                    'tanggal_mulai' => $tanggalMulai,
                    'tanggal_berakhir' => $tanggalBerakhir,
                    'file_bukti' => null,
                ]
            );
        }
    }
}
