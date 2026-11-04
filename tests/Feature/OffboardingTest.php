<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    foreach ([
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
        $table->string('status')->default('ONBOARDING');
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
});

afterEach(function () {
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
        'departemens',
    ] as $table) {
        Schema::dropIfExists($table);
    }
});

function createOffboardingStaff(string $status = 'AKTIF'): int
{
    return DB::table('karyawanstaffs')->insertGetId([
        'nama' => 'Dewi',
        'npk' => '1001',
        'departement' => 'HRD',
        'jabatan' => 'Staff',
        'tmk' => '2020-01-01',
        'status' => $status,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

test('HRD can start offboarding from an active employee profile and gets the default checklist', function () {
    $staffId = createOffboardingStaff();

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Mulai Offboarding');

    $this->post(route('offboarding.staff.start', $staffId), [
        'tanggal_pengajuan' => now()->toDateString(),
        'tanggal_kerja_terakhir' => now()->addDays(14)->toDateString(),
        'catatan' => 'Surat pengunduran diri diterima HR.',
    ])->assertRedirect(route('staff.show', $staffId))
        ->assertSessionHas('success');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('OFFBOARDING')
        ->and(DB::table('offboarding_task_karyawan')->where('karyawanstaff_id', $staffId)->count())->toBe(6);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('id="tab-offboarding"', false)
        ->assertSee('Offboarding')
        ->assertSee('Serah terima pekerjaan dan dokumen');

    $this->get(route('offboarding.index'))
        ->assertOk()
        ->assertSee('Dewi')
        ->assertSee('Checklist task offboarding');
});

test('employee profile counts down to the last working day from the offboarding period', function () {
    $today = now()->startOfDay();
    $this->travelTo($today);
    $staffId = createOffboardingStaff('OFFBOARDING');

    DB::table('offboarding_records')->insert([
        'karyawanstaff_id' => $staffId,
        'tanggal_pengajuan' => $today->copy()->subDays(10)->toDateString(),
        'tanggal_kerja_terakhir' => $today->copy()->addDays(4)->toDateString(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('H-4')
        ->assertSee('HARI TERAKHIR KERJA')
        ->assertSee($today->copy()->addDays(4)->format('d M Y'));
});

test('employee profile shows when the last working day is today or has passed', function () {
    $today = now()->startOfDay();
    $this->travelTo($today);
    $staffId = createOffboardingStaff('OFFBOARDING');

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
        ->assertSee('profile-offboarding-countdown is-urgent', false)
        ->assertDontSee('alert-danger', false);

    DB::table('offboarding_records')
        ->where('karyawanstaff_id', $staffId)
        ->update(['tanggal_kerja_terakhir' => $today->copy()->subDays(2)->toDateString()]);

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Lewat 2 hari');
});

test('offboarding can only start for active employees and requires valid dates', function () {
    $staffId = createOffboardingStaff('ONBOARDING');

    $this->from(route('staff.show', $staffId))
        ->post(route('offboarding.staff.start', $staffId), [
            'tanggal_pengajuan' => now()->toDateString(),
            'tanggal_kerja_terakhir' => now()->addDays(7)->toDateString(),
        ])
        ->assertSessionHasErrors('offboarding');

    $this->from(route('staff.show', $staffId))
        ->post(route('offboarding.staff.start', $staffId), [
            'tanggal_pengajuan' => now()->toDateString(),
            'tanggal_kerja_terakhir' => now()->subDay()->toDateString(),
        ])
        ->assertSessionHasErrors('tanggal_kerja_terakhir');

    expect(DB::table('offboarding_task_karyawan')->count())->toBe(0)
        ->and(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('ONBOARDING');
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

test('HRD cannot complete offboarding until all tasks are done and the last work date has arrived', function () {
    $staffId = createOffboardingStaff();
    $this->post(route('offboarding.staff.start', $staffId), [
        'tanggal_pengajuan' => now()->subDays(10)->toDateString(),
        'tanggal_kerja_terakhir' => now()->subDays(2)->toDateString(),
    ])->assertRedirect();

    $this->from(route('staff.show', $staffId))
        ->patch(route('offboarding.staff.complete', $staffId))
        ->assertSessionHasErrors('offboarding');

    DB::table('offboarding_task_karyawan')
        ->where('karyawanstaff_id', $staffId)
        ->update(['status' => 'selesai']);

    $this->patch(route('offboarding.staff.complete', $staffId))
        ->assertRedirect(route('staff.show', $staffId))
        ->assertSessionHas('success', 'Offboarding selesai. Status karyawan sekarang Tidak Aktif.');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('TIDAK AKTIF');

    $this->get(route('staff.show', $staffId))
        ->assertOk()
        ->assertSee('Riwayat checklist dan data pengunduran diri')
        ->assertSee('Selesai')
        ->assertDontSee('id="tab-offboarding"', false)
        ->assertDontSee('Selesaikan Offboarding');
});

test('offboarding completion cannot bypass a future last working date', function () {
    $staffId = createOffboardingStaff();
    $this->post(route('offboarding.staff.start', $staffId), [
        'tanggal_pengajuan' => now()->toDateString(),
        'tanggal_kerja_terakhir' => now()->addDays(5)->toDateString(),
    ]);
    DB::table('offboarding_task_karyawan')
        ->where('karyawanstaff_id', $staffId)
        ->update(['status' => 'selesai']);

    $this->from(route('staff.show', $staffId))
        ->patch(route('offboarding.staff.complete', $staffId))
        ->assertSessionHasErrors('offboarding');

    expect(DB::table('karyawanstaffs')->where('id', $staffId)->value('status'))->toBe('OFFBOARDING');
});
