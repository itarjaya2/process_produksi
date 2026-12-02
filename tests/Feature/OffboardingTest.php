<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Schema::disableForeignKeyConstraints();
    foreach ([
        'time_offs',
        'offboarding_task_karyawan',
        'offboarding_records',
        'offboarding_tasks',
        'training_participants',
        'trainings',
        'assets',
        'facilities',
        'personal',
        'onboarding_task_karyawan',
        'onboarding_tasks',
        'karyawanstaffs',
        'karyawans',
        'departemens',
    ] as $table) {
        Schema::dropIfExists($table);
    }

    Schema::create('karyawanstaffs', function ($table) {
        $table->id();
        $table->string('nama');
        $table->string('npk')->nullable();
        $table->string('departement')->nullable();
        $table->string('jabatan')->nullable();
        $table->date('tmk')->nullable();
        $table->date('kontrak_berakhir')->nullable();
        $table->string('status')->default('ONBOARDING');
        $table->timestamps();
    });

    Schema::create('karyawans', function ($table) {
        $table->id();
        $table->string('nama');
        $table->string('npk')->nullable();
        $table->string('departement')->nullable();
        $table->string('jabatan')->nullable();
        $table->string('golonganjabatan')->nullable();
        $table->string('bagian')->nullable();
        $table->date('tglmasuk')->nullable();
        $table->date('kontrak_berakhir')->nullable();
        $table->string('status')->default('AKTIF');
        $table->timestamps();
    });

    Schema::create('departemens', function ($table) {
        $table->id();
        $table->string('nama_departemen')->unique();
        $table->timestamps();
    });

    Schema::create('personal', function ($table) {
        $table->id();
        $table->foreignId('karyawanstaff_id')->nullable()->unique();
        $table->string('tempat_lahir')->nullable();
        $table->date('tanggal_lahir')->nullable();
        $table->text('alamat')->nullable();
        $table->string('no_telepon')->nullable();
        $table->string('email_pribadi')->nullable();
        $table->string('agama')->nullable();
        $table->string('status_pernikahan')->nullable();
        $table->string('pendidikan')->nullable();
        $table->string('pengalaman_kerja')->nullable();
        $table->string('informasi_tambahan')->nullable();
        $table->string('nama_bank')->nullable();
        $table->string('nomor_rekening')->nullable();
        $table->string('nama_pemilik_rekening')->nullable();
        $table->string('cabang_bank')->nullable();
        $table->string('nik')->nullable();
        $table->string('jenis_kelamin')->nullable();
        $table->string('golongan_darah')->nullable();
        $table->text('alamat_ktp')->nullable();
        $table->string('nama_kontak_darurat')->nullable();
        $table->string('hubungan_kontak_darurat')->nullable();
        $table->string('telepon_kontak_darurat')->nullable();
        $table->timestamps();
    });

    Schema::create('assets', function ($table) {
        $table->id();
        $table->string('name');
        $table->string('code')->unique();
        $table->timestamps();
    });

    Schema::create('facilities', function ($table) {
        $table->id();
        $table->foreignId('karyawanstaff_id')->nullable();
        $table->unsignedBigInteger('asset_id')->nullable();
        $table->date('tanggal_pemberian')->nullable();
        $table->string('kondisi')->nullable();
        $table->date('tanggal_pengembalian')->nullable();
        $table->text('keterangan')->nullable();
        $table->timestamps();
    });

    Schema::create('trainings', function ($table) {
        $table->id();
        $table->string('nama_pelatihan')->nullable();
        $table->date('tanggal_aktual')->nullable();
        $table->timestamps();
    });

    Schema::create('training_participants', function ($table) {
        $table->id();
        $table->unsignedBigInteger('karyawanstaff_id');
        $table->unsignedBigInteger('training_id');
        $table->decimal('nilai_pre_test', 5, 2)->nullable();
        $table->decimal('nilai_post_test', 5, 2)->nullable();
        $table->text('hasil_training')->nullable();
        $table->timestamps();
    });

    $onboardingMigration = require base_path('database/migrations/2026_10_14_000000_create_onboarding_tables.php');
    $onboardingMigration->up();
    $offboardingMigration = require base_path('database/migrations/2026_10_23_000000_create_offboarding_tables.php');
    $offboardingMigration->up();
    Schema::table('onboarding_task_karyawan', function ($table) {
        $table->unsignedBigInteger('karyawan_id')->nullable();
    });
    Schema::table('offboarding_task_karyawan', function ($table) {
        $table->unsignedBigInteger('karyawan_id')->nullable();
    });
    Schema::table('offboarding_records', function ($table) {
        $table->unsignedBigInteger('karyawan_id')->nullable();
    });
    Schema::enableForeignKeyConstraints();
});

afterEach(function () {
    Schema::disableForeignKeyConstraints();
    $offboardingMigration = require base_path('database/migrations/2026_10_23_000000_create_offboarding_tables.php');
    $offboardingMigration->down();
    $onboardingMigration = require base_path('database/migrations/2026_10_14_000000_create_onboarding_tables.php');
    $onboardingMigration->down();

    foreach ([
        'training_participants',
        'trainings',
        'assets',
        'facilities',
        'personal',
        'karyawanstaffs',
        'karyawans',
        'departemens',
    ] as $table) {
        Schema::dropIfExists($table);
    }
    Schema::enableForeignKeyConstraints();
});

function createOffboardingStaff(string $status = 'AKTIF', ?string $contractEndDate = null): int
{
    return DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Dewi',
        'npk' => '1001',
        'departement' => 'HRD',
        'jabatan' => 'Staff',
        'tmk' => '2020-01-01',
        'kontrak_berakhir' => $contractEndDate ?? now()->addDays(14)->toDateString(),
        'status' => $status,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

test('HRD can start offboarding from an active employee profile and gets the default checklist', function () {
    $lastWorkingDay = now()->addDays(14)->toDateString();
    $staffId = createOffboardingStaff('AKTIF', $lastWorkingDay);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Mulai Offboarding')
        ->assertSee(now()->addDays(14)->format('d M Y'))
        ->assertDontSee('name="tanggal_kerja_terakhir"', false);

    $this->post(route('offboarding.staff.start', $staffId), [
        'tanggal_pengajuan' => now()->toDateString(),
        'catatan' => 'Surat pengunduran diri diterima HR.',
    ])->assertRedirect(route('staff.show', $staffId))
        ->assertSessionHas('success');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('OFFBOARDING')
        ->and(\Carbon\Carbon::parse(DB::table('offboarding_records')->where('karyawanstaff_id', $staffId)->value('tanggal_kerja_terakhir'))->toDateString())->toBe($lastWorkingDay)
        ->and(DB::table('offboarding_task_karyawan')->where('karyawanstaff_id', $staffId)->count())->toBe(6);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('id="tab-offboarding"', false)
        ->assertSee('Offboarding')
        ->assertSee('Serah terima pekerjaan dan dokumen')
        ->assertSee('Simpan checklist di sini. Persetujuan akhir dilakukan HR dari halaman Offboarding.')
        ->assertDontSee('Selesaikan Offboarding');

    $this->get(route('offboarding.index'))
        ->assertOk()
        ->assertSee('Dewi')
        ->assertSee('Checklist task offboarding');
});

test('employee profile counts down to the contract end date during offboarding', function () {
    $today = now()->startOfDay();
    $this->travelTo($today);
    $lastWorkingDay = $today->copy()->addDays(4);
    $staffId = createOffboardingStaff('OFFBOARDING', $lastWorkingDay->toDateString());

    DB::table('offboarding_records')->insert([
        'karyawanstaff_id' => $staffId,
        'tanggal_pengajuan' => $today->copy()->subDays(10)->toDateString(),
        'tanggal_kerja_terakhir' => $today->copy()->addDays(7)->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('H-4')
        ->assertSee('HARI TERAKHIR KERJA')
        ->assertSee($lastWorkingDay->format('d M Y'));
});

test('employee profile shows when the last working day is today or has passed', function () {
    $today = now()->startOfDay();
    $this->travelTo($today);
    $staffId = createOffboardingStaff('OFFBOARDING', $today->toDateString());

    DB::table('offboarding_records')->insert([
        'karyawanstaff_id' => $staffId,
        'tanggal_pengajuan' => $today->copy()->subDays(7)->toDateString(),
        'tanggal_kerja_terakhir' => $today->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('HARI TERAKHIR KERJA')
        ->assertSee('HARI INI')
        ->assertSee('profile-offboarding-countdown is-urgent', false);

    DB::table('offboarding_records')
        ->where('karyawanstaff_id', $staffId)
        ->update(['tanggal_kerja_terakhir' => $today->toDateString()]);
    DB::table('karyawanstaffs')
        ->where('id', $staffId)
        ->update(['kontrak_berakhir' => $today->copy()->subDays(2)->toDateString()]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Lewat 2 hari');
});

test('offboarding can only start for active employees and requires valid dates', function () {
    $staffId = createOffboardingStaff('ONBOARDING');

    $this->from(route('staff.show', $staffId))
        ->post(route('offboarding.staff.start', $staffId), [
            'tanggal_pengajuan' => now()->toDateString(),
        ])
        ->assertSessionHasErrors('offboarding');

    $this->from(route('staff.show', $staffId))
        ->post(route('offboarding.staff.start', $staffId), [
            'tanggal_pengajuan' => now()->addDay()->toDateString(),
        ])
        ->assertSessionHasErrors('tanggal_pengajuan');

    expect(DB::table('offboarding_task_karyawan')->count())->toBe(0)
        ->and(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('ONBOARDING');
});

test('offboarding requires a contract end date and uses it as the last working day', function () {
    $staffId = createOffboardingStaff();
    DB::table('karyawanstaffs')->where('id', $staffId)->update(['kontrak_berakhir' => null]);

    $this->from(route('staff.show', $staffId))
        ->post(route('offboarding.staff.start', $staffId), [
            'tanggal_pengajuan' => now()->toDateString(),
            'catatan' => 'Surat diterima.',
        ])
        ->assertSessionHasErrors('kontrak_berakhir');

    expect(DB::table('offboarding_records')->where('karyawanstaff_id', $staffId)->exists())->toBeFalse()
        ->and(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('AKTIF');
});

test('updating an offboarding employee keeps the last working day in sync with the contract', function () {
    $currentContractEnd = now()->addDays(14)->toDateString();
    $updatedContractEnd = now()->addDays(20)->toDateString();
    $staffId = createOffboardingStaff('OFFBOARDING', $currentContractEnd);
    DB::table('departemens')->insert([
        'nama_departemen' => 'HRD',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('offboarding_records')->insert([
        'karyawanstaff_id' => $staffId,
        'tanggal_pengajuan' => now()->toDateString(),
        'tanggal_kerja_terakhir' => $currentContractEnd,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $payload = [
        'nama' => 'Dewi',
        'npk' => '1001',
        'departement' => 'HRD',
        'jabatan' => 'Staff',
        'tmk' => '2020-01-01',
        'status' => 'OFFBOARDING',
    ];

    $this->put(route('staff.update', $staffId), $payload + ['kontrak_berakhir' => null])
        ->assertSessionHasErrors('kontrak_berakhir');

    $this->put(route('staff.update', $staffId), $payload + ['kontrak_berakhir' => $updatedContractEnd])
        ->assertRedirect(route('staff.show', $staffId));

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('kontrak_berakhir'))->toBe($updatedContractEnd)
        ->and(\Carbon\Carbon::parse(DB::table('offboarding_records')->where('karyawanstaff_id', $staffId)->value('tanggal_kerja_terakhir'))->toDateString())->toBe($updatedContractEnd);
});

test('offboarding index lists employees without grouping by contract end date', function () {
    $firstContractEndDate = '2027-01-31';
    $secondContractEndDate = '2027-02-28';
    $firstStaffId = createOffboardingStaff('OFFBOARDING', $firstContractEndDate);
    $secondStaffId = createOffboardingStaff('OFFBOARDING', $secondContractEndDate);
    DB::table('departemens')->insert([
        [
            'nama_departemen' => 'HRD',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'nama_departemen' => 'Finance',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Laras',
        'npk' => '1002',
        'departement' => 'Tidak Terdaftar',
        'jabatan' => 'Staff',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    foreach ([
        [$firstStaffId, $firstContractEndDate],
        [$secondStaffId, $secondContractEndDate],
    ] as [$staffId, $lastWorkingDay]) {
        DB::table('offboarding_records')->insert([
            'karyawanstaff_id' => $staffId,
            'tanggal_pengajuan' => now()->toDateString(),
            'tanggal_kerja_terakhir' => $lastWorkingDay,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    $this->get(route('offboarding.index'))
        ->assertOk()
        ->assertSeeInOrder(['Asset', 'Training', 'Onboarding', 'Offboarding'])
        ->assertSee('href="'.route('offboarding.index').'"', false)
        ->assertSee('aria-current="page"', false)
        ->assertSeeInOrder(['id="offboardingStaffTab"', 'id="offboardingTasksTab"'])
        ->assertSee('class="tab-pane fade show active" id="offboardingStaffPanel"', false)
        ->assertSee('id="offboardingStaffSearch"', false)
        ->assertSee('id="offboardingStaffDepartment"', false)
        ->assertSee('<option value="HRD">HRD</option>', false)
        ->assertSee('<option value="Finance">Finance</option>', false)
        ->assertDontSee('<option value="Tidak Terdaftar">Tidak Terdaftar</option>', false)
        ->assertSeeInOrder(['No.', 'Karyawan', 'NPK', 'Dept', 'Jabatan', 'Tanggal Pengajuan', 'Hari Kerja Terakhir', 'Progres Task', 'Status', 'Aksi'])
        ->assertSee('data-offboarding-staff-row', false)
        ->assertSee('data-staff-name="Dewi"', false)
        ->assertDontSee('data-staff-name="Laras"', false)
        ->assertSee('data-staff-npk="1001"', false)
        ->assertSee('data-staff-department="HRD"', false)
        ->assertSee('id="offboardingStaffNoResults"', false)
        ->assertDontSee('data-offboarding-date-group', false)
        ->assertDontSee('Hari kerja terakhir:', false)
        ->assertSee('31 Jan 2027')
        ->assertSee('28 Feb 2027')
        ->assertSee('Dewi');
});

test('offboarding staff progress modal receives assigned task details', function () {
    $staffId = createOffboardingStaff('OFFBOARDING', '2027-01-31');
    $tasks = [
        ['name' => 'Serah terima alat kerja', 'status' => 'selesai'],
        ['name' => 'Pengembalian kartu akses', 'status' => 'belum selesai'],
    ];

    foreach ($tasks as $task) {
        $taskId = DB::table('offboarding_tasks')->insertGetId([
            'nama_task' => $task['name'],
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('offboarding_task_karyawan')->insert([
            'offboarding_task_id' => $taskId,
            'karyawanstaff_id' => $staffId,
            'status' => $task['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    $this->get(route('offboarding.index'))
        ->assertOk()
        ->assertSee('id="offboardingProgressModal"', false)
        ->assertSee('data-bs-target="#offboardingProgressModal"', false)
        ->assertSee('aria-label="Lihat progres offboarding Dewi"', false)
        ->assertSee('data-completed="1"', false)
        ->assertSee('data-total="2"', false)
        ->assertSee('data-progress="50"', false)
        ->assertSee('data-approval-ready="0"', false)
        ->assertSee('Serah terima alat kerja')
        ->assertSee('Pengembalian kartu akses');
});

test('an active employee cannot bypass offboarding by changing status in profile edit', function () {
    $staffId = createOffboardingStaff();
    DB::table('departemens')->insert([
        'nama_departemen' => 'HRD',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->from(route('staff.edit', $staffId))
        ->put(route('staff.update', $staffId), [
            'nama' => 'Dewi',
            'npk' => '1001',
            'departement' => 'HRD',
            'jabatan' => 'Staff',
            'tmk' => '2020-01-01',
            'status' => 'TIDAK AKTIF',
        ])
        ->assertSessionHasErrors('status');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('AKTIF');
});

test('HRD can rename an offboarding task without changing its assigned checklist records', function () {
    $taskId = DB::table('offboarding_tasks')->where('nama_task', 'Exit interview')->value('id');

    $this->put(route('offboarding.tasks.update', $taskId), [
        'nama_task' => 'Wawancara keluar',
    ])->assertRedirect(route('offboarding.index'))
        ->assertSessionHas('success');

    expect(DB::table('offboarding_tasks')->where('id', $taskId)->value('nama_task'))
        ->toBe('Wawancara keluar');
});

test('HRD can approve offboarding from the Offboarding page after all tasks and the last work date', function () {
    $staffId = createOffboardingStaff('AKTIF', now()->subDays(2)->toDateString());
    $this->post(route('offboarding.staff.start', $staffId), [
        'tanggal_pengajuan' => now()->subDays(10)->toDateString(),
    ])->assertRedirect();

    $this->from(route('staff.show', $staffId))
        ->patch(route('offboarding.staff.approve', $staffId))
        ->assertSessionHasErrors('offboarding');

    DB::table('offboarding_task_karyawan')
        ->where('karyawanstaff_id', $staffId)
        ->update(['status' => 'selesai']);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Simpan Perubahan')
        ->assertDontSee('Selesaikan Offboarding');

    $this->get(route('offboarding.index'))
        ->assertOk()
        ->assertSee('data-approval-ready="1"', false)
        ->assertSee('data-can-approve="1"', false)
        ->assertSee('Setujui Offboarding')
        ->assertSee(route('offboarding.staff.approve', $staffId), false);

    $this->patch(route('offboarding.staff.approve', $staffId))
        ->assertRedirect(route('offboarding.index'))
        ->assertSessionHas('success', 'Offboarding disetujui. Status karyawan sekarang Tidak Aktif.');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('TIDAK AKTIF');

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Riwayat checklist dan data pengunduran diri')
        ->assertSee('Selesai')
        ->assertDontSee('id="tab-offboarding"', false)
        ->assertDontSee('Selesaikan Offboarding')
        ->assertDontSee('Approve Offboarding');
});

test('offboarding completion cannot bypass a future last working date', function () {
    $staffId = createOffboardingStaff('AKTIF', now()->addDays(5)->toDateString());
    $this->post(route('offboarding.staff.start', $staffId), [
        'tanggal_pengajuan' => now()->toDateString(),
    ]);
    DB::table('offboarding_task_karyawan')
        ->where('karyawanstaff_id', $staffId)
        ->update(['status' => 'selesai']);

    $this->get(route('offboarding.index'))
        ->assertOk()
        ->assertSee('data-approval-ready="1"', false)
        ->assertSee('data-can-approve="0"', false);

    $this->from(route('staff.show', $staffId))
        ->patch(route('offboarding.staff.approve', $staffId))
        ->assertSessionHasErrors('offboarding');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('OFFBOARDING');
});
