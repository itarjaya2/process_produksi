<?php

use App\Models\NewLemburStaff;
use App\Models\NewLemburStaffDetail;
use App\Models\LemburActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Schema::dropIfExists('new_lemburstaff_details');
    Schema::dropIfExists('new_lemburstaff');
    Schema::dropIfExists('karyawanstaffs');

    Schema::create('karyawanstaffs', function ($table) {
        $table->id();
        $table->string('nama');
        $table->string('npk')->nullable();
        $table->string('departement')->nullable();
        $table->string('jabatan')->nullable();
        $table->string('status')->default('AKTIF');
        $table->timestamps();
    });

    Schema::create('new_lemburstaff', function ($table) {
        $table->id();
        $table->date('tgllembur')->nullable();
        $table->boolean('is_hari_besar')->default(false);
        $table->unsignedBigInteger('created_by')->nullable();
        $table->string('pemberiperintah')->nullable();
        $table->timestamps();
    });

    Schema::create('new_lemburstaff_details', function ($table) {
        $table->id();
        $table->unsignedBigInteger('new_lemburstaff_id');
        $table->string('npk')->nullable();
        $table->string('departement')->nullable();
        $table->string('namakaryawan')->nullable();
        $table->string('jabatan')->nullable();
        $table->dateTime('mulai')->nullable();
        $table->string('istirahat')->nullable();
        $table->dateTime('berakhir')->nullable();
        $table->string('pekerjaan')->nullable();
        $table->string('keteranganpekerjaan')->nullable();
        $table->string('hasillembur')->nullable();
        $table->string('unit')->nullable();
        $table->string('status')->nullable();
        $table->string('note')->nullable();
        $table->timestamps();
    });
});

function newlemburstaffPayload(array $overrides = []): array
{
    // Tanggal lembur untuk user non-HRGA maksimal H-1 (kemarin),
    // jadi payload uji memakai tanggal kemarin secara dinamis.
    $tgl = now()->subDay()->toDateString();

    $payload = array_merge([
        'tgllembur' => $tgl,
        'status' => 'Waiting',
        'pemberiperintah' => 'Manajer HRD',
        'namakaryawan' => ['Dewi Lestari'],
        'departement' => ['Produksi'],
        'jabatan' => ['Staff Produksi'],
        'mulai' => [$tgl.'T08:00'],
        'istirahat' => [60],
        'berakhir' => [$tgl.'T11:00'],
        'pekerjaan' => ['Packing'],
        'unit' => ['PCS'],
        'hasillembur' => ['120 dus'],
        'keteranganpekerjaan' => ['Selesai tepat waktu'],
    ], $overrides);

    // Fixture master untuk pengajuan sukses; fixture yang sudah dibuat tes tetap dipakai.
    foreach (is_array($payload['namakaryawan'] ?? null) ? array_unique($payload['namakaryawan']) : [] as $name) {
        if (!is_string($name) || DB::table('karyawanstaffs')->where('nama', $name)->exists()) {
            continue;
        }

        DB::table('karyawanstaffs')->insert([
            'nama' => $name,
            'npk' => 'TEST-'.strtoupper(substr(sha1($name), 0, 8)),
            'departement' => 'Produksi',
            'jabatan' => 'Staff Produksi',
            'status' => 'AKTIF',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return $payload;
}

/**
 * Buat user uji dengan role & departemen tertentu untuk simulasi alur approval staff.
 */
function newlemburstaffUser(string $roles = 'user', string $departement = 'Produksi'): User
{
    return User::factory()->create([
        'roles' => $roles,
        'departement' => $departement,
    ]);
}

it('menyimpan lembur staff sebagai header beserta detailnya', function () {
    $user = newlemburstaffUser();

    $this->actingAs($user)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload())
        ->assertRedirect(route('newlemburstaff.index'));

    $this->assertDatabaseHas('new_lemburstaff', [
        'tgllembur' => now()->subDay()->toDateString(),
        'created_by' => $user->id,
        'pemberiperintah' => 'Manajer HRD',
    ]);
    $this->assertDatabaseHas('new_lemburstaff_details', [
        'namakaryawan' => 'Dewi Lestari',
        'departement' => 'Produksi',
        'istirahat' => '60',
        'status' => 'Waiting',
    ]);
    $this->actingAs($user)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('2,00')
        ->assertSee('Pemberi Perintah')
        ->assertSee('Created By')
        ->assertSee('Manajer HRD')
        ->assertSee($user->name);
    expect(NewLemburStaff::with('creator')->firstOrFail()->creator->name)->toBe($user->name);
});

it('menyimpan hari besar dan menghitung kategori LH untuk staff', function () {
    $user = newlemburstaffUser();
    $date = now()->subDay()->toDateString();

    $this->actingAs($user)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'is_hari_besar' => '1',
            'mulai' => [$date.'T08:00'],
            'istirahat' => [0],
            'berakhir' => [$date.'T15:00'],
        ]))
        ->assertRedirect(route('newlemburstaff.index'));

    $header = NewLemburStaff::firstOrFail();
    expect($header->is_hari_besar)->toBeTrue();

    $this->actingAs($user)
        ->get(route('newlemburstaff.edit', $header->id))
        ->assertOk()
        ->assertSee('checked', false);

    $this->actingAs($user)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('LH')
        ->assertSee('title="Hari Besar">B', false);

    $this->actingAs($user)
        ->put(route('newlemburstaff.update', $header->id), newlemburstaffPayload([
            'mulai' => [$date.'T08:00'],
            'istirahat' => [0],
            'berakhir' => [$date.'T15:00'],
        ]))
        ->assertRedirect(route('newlemburstaff.index'));

    expect($header->fresh()->is_hari_besar)->toBeFalse();

    $this->actingAs($user)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertDontSee('title="Hari Besar">B', false);
});

it('mencatat pembuat dan perubahan lembur staff serta membatasi log per departemen', function () {
    $requester = newlemburstaffUser('user', 'Produksi');
    $date = now()->subDay()->toDateString();

    $this->actingAs($requester)->post(route('newlemburstaff.store'), newlemburstaffPayload())
        ->assertRedirect(route('newlemburstaff.index'));

    $header = NewLemburStaff::with('details')->firstOrFail();
    $createdLog = LemburActivityLog::where('module', 'staff')->where('event_type', 'created')->firstOrFail();
    expect($createdLog->user_id)->toBe($requester->id)
        ->and($createdLog->employee_name)->toBe('Dewi Lestari')
        ->and($createdLog->changes['Tanggal lembur']['new'])->toBe(now()->subDay()->format('d/m/Y'));

    $this->actingAs($requester)->put(route('newlemburstaff.update', $header->id), newlemburstaffPayload([
        'pekerjaan' => ['Pekerjaan Staff Baru'],
        'berakhir' => [$date.'T12:00'],
    ]))->assertRedirect(route('newlemburstaff.index'));

    $this->actingAs(newlemburstaffUser('user', 'QA'))
        ->get(route('lembur-activity-logs.index', ['module' => 'staff']))
        ->assertOk()
        ->assertDontSee('Dewi Lestari')
        ->assertSee('Belum ada riwayat aktivitas lembur.');

    $this->actingAs(newlemburstaffUser('dept', 'HRGA'))
        ->get(route('lembur-activity-logs.index', ['module' => 'staff']))
        ->assertOk()
        ->assertSee('Dewi Lestari')
        ->assertSee('Pekerjaan Staff Baru');
});

it('menampilkan export staff untuk Kadept dan menolak pengaju biasa', function () {
    $requester = newlemburstaffUser();
    $this->actingAs($requester)->post(route('newlemburstaff.store'), newlemburstaffPayload());
    $kadept = newlemburstaffUser('kadept', 'Produksi');

    $this->actingAs($kadept)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('href="'.route('newlemburstaff.export').'"', false);

    $this->actingAs($requester)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertDontSee('href="'.route('newlemburstaff.export').'"', false);

    $this->actingAs($requester)
        ->get(route('newlemburstaff.export'))
        ->assertRedirect(route('newlemburstaff.index'))
        ->assertSessionHas('access_denied_message', 'Hanya HRD dan Kadept yang dapat mengekspor data lembur.');
});

it('mengambil NPK staff dari master karyawan dan menampilkannya saat edit', function () {
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Dewi Lestari',
        'npk' => 'NPK-2001',
        'departement' => 'Produksi',
        'jabatan' => 'Staff Produksi',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $user = newlemburstaffUser();

    $this->actingAs($user)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload(['npk' => ['NPK-PALSU']]))
        ->assertRedirect(route('newlemburstaff.index'));

    $this->assertDatabaseHas('new_lemburstaff_details', [
        'namakaryawan' => 'Dewi Lestari',
        'npk' => 'NPK-2001',
    ]);

    $this->actingAs($user)
        ->get(route('newlemburstaff.edit', NewLemburStaff::firstOrFail()->id))
        ->assertOk()
        ->assertSee('value="NPK-2001"', false);

    $this->actingAs($user)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('NPK-2001');
});

it('menolak pengajuan staff jika NPK master karyawan kosong', function () {
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Dewi Lestari',
        'npk' => null,
        'departement' => 'Produksi',
        'jabatan' => 'Staff Produksi',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs(newlemburstaffUser())
        ->post(route('newlemburstaff.store'), newlemburstaffPayload())
        ->assertSessionHasErrors('npk.0');

    expect(NewLemburStaff::count())->toBe(0);
});

it('membatasi datalist karyawan staff sesuai departemen kecuali HRD', function () {
    DB::table('karyawanstaffs')->insert([
        'nama' => 'Karyawan HRGA',
        'npk' => 'NPK-HRGA',
        'departement' => 'HRGA',
        'jabatan' => 'Staff HRGA',
        'status' => 'AKTIF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $user = newlemburstaffUser('user', 'Produksi');
    $payload = newlemburstaffPayload();

    $this->actingAs($user)
        ->get(route('newlemburstaff.create'))
        ->assertOk()
        ->assertSee('value="Dewi Lestari"', false)
        ->assertDontSee('value="Karyawan HRGA"', false);

    $this->actingAs($user)
        ->post(route('newlemburstaff.store'), $payload)
        ->assertRedirect(route('newlemburstaff.index'));

    $this->actingAs($user)
        ->get(route('newlemburstaff.edit', NewLemburStaff::firstOrFail()->id))
        ->assertOk()
        ->assertSee('value="Dewi Lestari"', false)
        ->assertDontSee('value="Karyawan HRGA"', false);

    $hrd = newlemburstaffUser('user', 'HRGA');
    $this->actingAs($hrd)
        ->get(route('newlemburstaff.create'))
        ->assertOk()
        ->assertSee('value="Dewi Lestari"', false)
        ->assertSee('value="Karyawan HRGA"', false);
});

it('menggunakan satu ID header untuk beberapa detail staff dalam satu pengajuan', function () {
    $user = newlemburstaffUser();
    $date = now()->subDay()->toDateString();

    $this->actingAs($user)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'namakaryawan' => ['Dewi Lestari', 'Rudi Hartono'],
            'departement' => ['Produksi', 'Produksi'],
            'jabatan' => ['Staff Produksi', 'Staff Produksi'],
            'mulai' => [$date.'T08:00', $date.'T09:00'],
            'istirahat' => [0, 0],
            'berakhir' => [$date.'T10:00', $date.'T11:00'],
        ]))
        ->assertRedirect(route('newlemburstaff.index'));

    $header = NewLemburStaff::with('details')->firstOrFail();
    $details = $header->details;

    expect(NewLemburStaff::count())->toBe(1)
        ->and($details)->toHaveCount(2)
        ->and($details->pluck('new_lemburstaff_id')->unique()->all())->toBe([$header->id])
        ->and($details->pluck('id')->unique())->toHaveCount(2);

    $this->actingAs($user)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('ID Group')
        ->assertSee('>'.$header->id.'</td>', false);
});

it('menampilkan Waiting List kepada kadept dan menyembunyikan Waiting dari HRD staff', function () {
    $requester = newlemburstaffUser();
    $date = now()->subDay()->toDateString();
    $names = ['Antrian Kadept Staff', 'Antrian HRD Staff', 'Sudah Disetujui Staff'];

    $this->actingAs($requester)->post(route('newlemburstaff.store'), newlemburstaffPayload([
        'namakaryawan' => $names,
        'departement' => ['Produksi', 'Produksi', 'Produksi'],
        'jabatan' => ['Staff Produksi', 'Staff Produksi', 'Staff Produksi'],
        'mulai' => [$date.'T08:00', $date.'T09:00', $date.'T10:00'],
        'istirahat' => [0, 0, 0],
        'berakhir' => [$date.'T08:30', $date.'T09:30', $date.'T10:30'],
    ]))->assertRedirect(route('newlemburstaff.index'));

    $details = NewLemburStaffDetail::all()->keyBy('namakaryawan');
    $details['Antrian HRD Staff']->update(['status' => 'Waiting List']);
    $details['Sudah Disetujui Staff']->update(['status' => 'Approve']);

    $kadeptResponse = $this->actingAs(newlemburstaffUser('kadept', 'Produksi'))
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('Antrian Kadept Staff')
        ->assertSee('Antrian HRD Staff')
        ->assertSee('Sudah Disetujui Staff')
        ->assertViewHas('stats', fn ($stats) => $stats['waiting'] === 2 && $stats['approve'] === 1);
    preg_match('/<select name="status"[^>]*>(.*?)<\\/select>/s', $kadeptResponse->getContent(), $filterOptions);
    $this->assertStringContainsString('value="Waiting List"', $filterOptions[1] ?? '');

    $hrdResponse = $this->actingAs(newlemburstaffUser('dept', 'HRGA'))
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertDontSee('Antrian Kadept Staff')
        ->assertSee('Antrian HRD Staff')
        ->assertSee('Sudah Disetujui Staff')
        ->assertViewHas('stats', fn ($stats) => $stats['waiting'] === 1 && $stats['approve'] === 1);
    preg_match('/<select name="status"[^>]*>(.*?)<\\/select>/s', $hrdResponse->getContent(), $filterOptions);
    $this->assertStringNotContainsString('value="Waiting"', $filterOptions[1] ?? '');

    $this->actingAs($requester)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('Antrian Kadept Staff')
        ->assertSee('Antrian HRD Staff')
        ->assertSee('Sudah Disetujui Staff')
        ->assertViewHas('stats', fn ($stats) => $stats['waiting'] === 2 && $stats['approve'] === 1);

    $this->actingAs(newlemburstaffUser('kadept', 'Produksi'))
        ->get(route('newlemburstaff.index', ['status' => 'Waiting List']))
        ->assertOk()
        ->assertSee('Antrian HRD Staff');

    $this->actingAs(newlemburstaffUser('dept', 'HRGA'))
        ->get(route('newlemburstaff.index', ['status' => 'Waiting']))
        ->assertOk()
        ->assertDontSee('Antrian Kadept Staff');
});

it('memfilter baris departemen dalam satu header dan memproses status per detail staff', function () {
    $requester = newlemburstaffUser('user', 'Prodev');
    $date = now()->subDay()->toDateString();

    $this->actingAs($requester)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'namakaryawan' => ['Karyawan HRGA', 'Karyawan Prodev'],
            'departement' => ['HRGA', 'Prodev'],
            'jabatan' => ['Staff HRGA', 'Staff Prodev'],
            'mulai' => [$date.'T08:00', $date.'T08:00'],
            'istirahat' => [0, 0],
            'berakhir' => [$date.'T15:00', $date.'T15:00'],
        ]))
        ->assertRedirect(route('newlemburstaff.index'));

    $header = NewLemburStaff::with('details')->firstOrFail();
    $hrgaDetail = $header->details->firstWhere('departement', 'HRGA');
    $prodevDetail = $header->details->firstWhere('departement', 'Prodev');

    $this->actingAs($requester)
        ->get(route('newlemburstaff.index', ['departement' => 'HRGA']))
        ->assertOk()
        ->assertSee('Karyawan Prodev')
        ->assertDontSee('Karyawan HRGA')
        ->assertSee('disabled aria-label="Departemen terkunci"', false)
        ->assertSee('name="departement" value="Prodev"', false)
        ->assertViewHas('stats', fn ($stats) => $stats['karyawan'] === 1 && $stats['waiting'] === 1);

    $kadept = newlemburstaffUser('kadept', 'Prodev');
    $this->actingAs($kadept)
        ->put(route('newlemburstaff.status', $hrgaDetail->id), ['newStatus' => 'Waiting List'])
        ->assertRedirect(route('newlemburstaff.index'))
        ->assertSessionHas('access_denied_message', 'Pengajuan ini bukan milik departemen Anda.');

    $this->actingAs($kadept)
        ->put(route('newlemburstaff.status', $prodevDetail->id), ['newStatus' => 'Waiting List'])
        ->assertRedirect();

    expect($prodevDetail->fresh()->status)->toBe('Waiting List')
        ->and($hrgaDetail->fresh()->status)->toBe('Waiting');

    $hrd = newlemburstaffUser('dept', 'HRGA');
    $this->actingAs($hrd)
        ->put(route('newlemburstaff.status', $prodevDetail->id), ['newStatus' => 'Approve'])
        ->assertRedirect();

    expect($prodevDetail->fresh()->status)->toBe('Approve')
        ->and($hrgaDetail->fresh()->status)->toBe('Waiting');

    $this->actingAs($hrd)
        ->get(route('newlemburstaff.index', ['departement' => 'Prodev', 'status' => 'Approve']))
        ->assertOk()
        ->assertSee('Karyawan Prodev')
        ->assertDontSee('Karyawan HRGA')
        ->assertViewHas('stats', fn ($stats) => $stats['karyawan'] === 1 && $stats['approve'] === 1);
});

it('menolak jadwal lembur staff yang sama untuk karyawan pada tanggal yang sama', function () {
    $user = newlemburstaffUser();

    $this->actingAs($user)->post(route('newlemburstaff.store'), newlemburstaffPayload());

    $this->actingAs($user)->post(route('newlemburstaff.store'), newlemburstaffPayload())
        ->assertSessionHasErrors('mulai.0');

    expect(NewLemburStaff::count())->toBe(1);
});

it('mengizinkan karyawan staff yang sama lembur lagi pada tanggal sama dengan jam berbeda', function () {
    $user = newlemburstaffUser();
    $tgl = now()->subDay()->toDateString();

    $this->actingAs($user)->post(route('newlemburstaff.store'), newlemburstaffPayload());
    $this->actingAs($user)->post(route('newlemburstaff.store'), newlemburstaffPayload([
        'mulai' => [$tgl.'T13:00'],
        'berakhir' => [$tgl.'T16:00'],
    ]))->assertRedirect(route('newlemburstaff.index'));

    expect(NewLemburStaffDetail::count())->toBe(2);
});

it('mengizinkan karyawan staff sama jika jadwal kedua dimulai setelah jadwal pertama selesai', function () {
    $tgl = now()->subDay()->toDateString();

    $this->actingAs(newlemburstaffUser())
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'namakaryawan' => ['Dewi Lestari', 'Dewi Lestari'],
            'departement' => ['Produksi', 'Produksi'],
            'jabatan' => ['Staff Produksi', 'Staff Produksi'],
            'mulai' => [$tgl.'T08:00', $tgl.'T13:00'],
            'berakhir' => [$tgl.'T11:00', $tgl.'T16:00'],
            'istirahat' => [60, 0],
        ]))->assertRedirect(route('newlemburstaff.index'));

    expect(NewLemburStaffDetail::count())->toBe(2);
});

it('menolak jadwal baris kedua staff yang dimulai sebelum jadwal pertama selesai', function () {
    $tgl = now()->subDay()->toDateString();

    $this->actingAs(newlemburstaffUser())
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'namakaryawan' => ['Dewi Lestari', 'Dewi Lestari'],
            'departement' => ['Produksi', 'Produksi'],
            'jabatan' => ['Staff Produksi', 'Staff Produksi'],
            'mulai' => [$tgl.'T08:00', $tgl.'T10:00'],
            'berakhir' => [$tgl.'T11:00', $tgl.'T13:00'],
            'istirahat' => [0, 0],
        ]))->assertSessionHasErrors('mulai.1');

    expect(NewLemburStaff::count())->toBe(0);
});

it('menolak jam selesai staff lebih kecil jika tanggalnya masih sama dengan tanggal mulai', function () {
    $tgl = now()->subDay()->toDateString();

    $this->actingAs(newlemburstaffUser())
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'mulai' => [$tgl.'T22:00'],
            'berakhir' => [$tgl.'T02:00'],
            'istirahat' => [0],
        ]))->assertSessionHasErrors('berakhir.0');

    expect(NewLemburStaff::count())->toBe(0);
});

it('menghitung lembur staff lewat tengah malam jika tanggal selesai dipilih keesokan hari', function () {
    $tgl = now()->subDay()->toDateString();
    $besok = \Carbon\Carbon::parse($tgl)->addDay()->toDateString();

    $this->actingAs(newlemburstaffUser())
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'mulai' => [$tgl.'T22:00'],
            'berakhir' => [$besok.'T02:00'],
            'istirahat' => [0],
        ]))->assertRedirect(route('newlemburstaff.index'));

    $this->actingAs(newlemburstaffUser())->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('4,00');
});

it('menolak mulai yang berbeda tanggal dengan tgllembur', function () {
    $tgl = now()->subDay()->toDateString();
    $hariIni = now()->toDateString();

    $this->actingAs(newlemburstaffUser())
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'tgllembur' => $tgl,
            'mulai' => [$hariIni.'T08:00'],
            'berakhir' => [$hariIni.'T11:00'],
        ]))->assertSessionHasErrors('mulai.0');

    expect(NewLemburStaff::count())->toBe(0);
});

it('menolak update ke jadwal karyawan staff yang sama pada tanggal dan jam yang sama', function () {
    $user = newlemburstaffUser();
    $tgl = now()->subDay()->toDateString();

    $this->actingAs($user)->post(route('newlemburstaff.store'), newlemburstaffPayload([
        'namakaryawan' => ['Dewi Lestari'],
        'departement' => ['Produksi'],
        'jabatan' => ['Staff Produksi'],
        'mulai' => [$tgl.'T08:00'],
        'berakhir' => [$tgl.'T11:00'],
        'istirahat' => [60],
    ]));

    $this->actingAs($user)->post(route('newlemburstaff.store'), newlemburstaffPayload([
        'namakaryawan' => ['Rudi Hartono'],
        'departement' => ['Produksi'],
        'jabatan' => ['Staff Produksi'],
        'mulai' => [$tgl.'T13:00'],
        'berakhir' => [$tgl.'T16:00'],
        'istirahat' => [0],
    ]));

    $header = NewLemburStaff::orderByDesc('id')->first();

    $this->actingAs($user)->put(route('newlemburstaff.update', $header->id), newlemburstaffPayload([
        'namakaryawan' => ['Dewi Lestari'],
        'jabatan' => ['Staff Produksi'],
        'istirahat' => [0],
        'status' => null,
    ]))->assertSessionHasErrors('mulai.0');

    expect($header->details()->first()->namakaryawan)->toBe('Rudi Hartono');
});

it('menjalankan alur approval staff: kadept meneruskan ke HRD lalu HRD menyetujui tanpa fitur hapus', function () {
    // 1) Pengaju (role user) membuat pengajuan -> status Waiting.
    $requester = newlemburstaffUser();
    $this->actingAs($requester)->post(route('newlemburstaff.store'), newlemburstaffPayload());
    $header = NewLemburStaff::firstOrFail();
    expect($header->details()->first()->status)->toBe('Waiting');

    // 2) Kadept departemen yang sama meneruskan ke HRD -> Waiting List.
    $kadept = newlemburstaffUser('kadept', 'Produksi');
    $detailId = $header->details()->firstOrFail()->id;
    $this->actingAs($kadept)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('status-pill-button status-trigger', false)
        ->assertSee('class="status-row-trigger" tabindex="0"', false)
        ->assertSee('data-url="'.route('newlemburstaff.status', $detailId).'"', false)
        ->assertSee('href="'.route('newlemburstaff.edit', $header->id).'"', false)
        ->assertDontSee('aria-label="Hapus pengajuan #'.$header->id.'"', false)
        ->assertDontSee('bx-dots-vertical-rounded', false);
    $this->actingAs($kadept)->get(route('newlemburstaff.edit', $header->id))->assertOk();
    $this->actingAs($kadept)->put(route('newlemburstaff.status', $detailId), ['newStatus' => 'Waiting List'])
        ->assertRedirect();
    expect($header->fresh()->details()->first()->status)->toBe('Waiting List');
    $this->actingAs($kadept)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('Dewi Lestari')
        ->assertSee('Waiting List')
        ->assertSee('href="'.route('newlemburstaff.edit', $header->id).'"', false)
        ->assertSee('aria-label="Edit pengajuan #'.$header->id.'"', false);
    $this->actingAs($kadept)->get(route('newlemburstaff.edit', $header->id))->assertOk();

    // 3) HRD (departemen HRGA) menyetujui -> Approve.
    $hrd = newlemburstaffUser('dept', 'HRGA');
    $this->actingAs($hrd)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('data-url="'.route('newlemburstaff.status', $detailId).'"', false)
        ->assertDontSee('bx-trash', false)
        ->assertDontSee('bx-dots-vertical-rounded', false);
    $this->actingAs($hrd)->put(route('newlemburstaff.status', $detailId), ['newStatus' => 'Approve'])
        ->assertRedirect();
    expect($header->fresh()->details()->first()->status)->toBe('Approve');

    // Endpoint hapus sudah tidak tersedia untuk siapa pun.
    $this->actingAs($hrd)->delete('/newlemburstaff/'.$header->id)
        ->assertMethodNotAllowed();

    expect(NewLemburStaff::count())->toBe(1)
        ->and(NewLemburStaffDetail::count())->toBe(1);
});

it('melarang pengaju staff mengubah status sendiri (self-approve)', function () {
    $user = newlemburstaffUser();
    $this->actingAs($user)->post(route('newlemburstaff.store'), newlemburstaffPayload());
    $header = NewLemburStaff::firstOrFail();

    $this->actingAs($user)->put(route('newlemburstaff.status', $header->id), ['newStatus' => 'Approve'])
        ->assertRedirect(route('newlemburstaff.index'))
        ->assertSessionHas('access_denied_message', 'Anda tidak diizinkan mengubah status pengajuan.');

    expect($header->fresh()->details()->first()->status)->toBe('Waiting');
});

it('menolak jadwal karyawan staff yang sama jika jam mulai dan selesai sama dalam satu pengajuan', function () {
    $tgl = now()->subDay()->toDateString();

    $this->actingAs(newlemburstaffUser())
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'namakaryawan' => ['Dewi Lestari', 'Dewi Lestari'],
            'departement' => ['Produksi', 'Produksi'],
            'jabatan' => ['Staff Produksi', 'Staff Produksi'],
            'mulai' => [$tgl.'T08:00', $tgl.'T08:00'],
            'berakhir' => [$tgl.'T11:00', $tgl.'T11:00'],
            'istirahat' => [60, 0],
        ]))->assertSessionHasErrors('mulai.1');

    expect(NewLemburStaff::count())->toBe(0);
});

it('mengizinkan tanggal lembur staff hari ini dan masa depan untuk user non-HRGA', function () {
    $user = newlemburstaffUser();
    $today = now()->toDateString();

    $this->actingAs($user)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'tgllembur' => $today,
            'mulai' => [$today.'T08:00'],
            'berakhir' => [$today.'T11:00'],
        ]))->assertRedirect(route('newlemburstaff.index'));

    $future = now()->addDay()->toDateString();
    $this->actingAs($user)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'tgllembur' => $future,
            'mulai' => [$future.'T08:00'],
            'berakhir' => [$future.'T11:00'],
        ]))->assertRedirect(route('newlemburstaff.index'));

    expect(NewLemburStaff::count())->toBe(2);
});

it('mengizinkan HRGA menginput tanggal lembur staff hari ini', function () {
    $hrd = newlemburstaffUser('dept', 'HRGA');

    $this->actingAs($hrd)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'tgllembur' => now()->toDateString(),
            'mulai' => [now()->toDateString().'T08:00'],
            'berakhir' => [now()->toDateString().'T11:00'],
        ]))->assertRedirect(route('newlemburstaff.index'));

    expect(NewLemburStaff::count())->toBe(1);
});

it('bulk approve staff meneruskan Waiting oleh kadept dan menyetujui Waiting List oleh HRD', function () {
    $requester = newlemburstaffUser();
    $tgl = now()->subDay()->toDateString();

    $this->actingAs($requester)->post(route('newlemburstaff.store'), newlemburstaffPayload());
    $this->actingAs($requester)->post(route('newlemburstaff.store'), newlemburstaffPayload([
        'namakaryawan' => ['Bulk Staff'],
        'mulai' => [$tgl.'T13:00'],
        'berakhir' => [$tgl.'T16:00'],
    ]));

    $detailIds = NewLemburStaffDetail::orderBy('id')->pluck('id')->all();
    $kadept = newlemburstaffUser('kadept', 'Produksi');

    $this->actingAs($kadept)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('bulkApproveForm', false)
        ->assertSee('name="detail_ids[]"', false);

    NewLemburStaffDetail::findOrFail($detailIds[1])->update(['departement' => 'QA']);
    $this->actingAs($kadept)
        ->post(route('newlemburstaff.bulk-approve'), ['detail_ids' => $detailIds])
        ->assertRedirect(route('newlemburstaff.index'))
        ->assertSessionHas('access_denied_message');
    expect(NewLemburStaffDetail::findOrFail($detailIds[0])->status)->toBe('Waiting');

    NewLemburStaffDetail::findOrFail($detailIds[1])->update(['departement' => 'Produksi']);

    // Bulk approve harus all-or-nothing jika pilihan memiliki status yang berbeda.
    NewLemburStaffDetail::findOrFail($detailIds[1])->update(['status' => 'Approve']);
    $this->actingAs($kadept)
        ->post(route('newlemburstaff.bulk-approve'), ['detail_ids' => $detailIds])
        ->assertRedirect(route('newlemburstaff.index'))
        ->assertSessionHas('access_denied_message');
    expect(NewLemburStaffDetail::findOrFail($detailIds[0])->status)->toBe('Waiting');

    NewLemburStaffDetail::findOrFail($detailIds[1])->update(['status' => 'Waiting']);
    $this->actingAs($kadept)
        ->post(route('newlemburstaff.bulk-approve'), ['detail_ids' => $detailIds])
        ->assertRedirect(route('newlemburstaff.index'))
        ->assertSessionHas('success', '2 pengajuan berhasil diproses menjadi Waiting List.');
    expect(NewLemburStaffDetail::whereIn('id', $detailIds)->pluck('status')->unique()->all())->toBe(['Waiting List']);

    $hrd = newlemburstaffUser('dept', 'HRGA');
    $this->actingAs($hrd)
        ->post(route('newlemburstaff.bulk-approve'), ['detail_ids' => $detailIds])
        ->assertRedirect(route('newlemburstaff.index'))
        ->assertSessionHas('success', '2 pengajuan berhasil diproses menjadi Approve.');
    expect(NewLemburStaffDetail::whereIn('id', $detailIds)->pluck('status')->unique()->all())->toBe(['Approve']);
});

it('menolak backdate lebih dari H-1 untuk user staff non-HRGA', function () {
    $tgl = now()->subDays(2)->toDateString();

    $this->actingAs(newlemburstaffUser())
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'tgllembur' => $tgl,
            'mulai' => [$tgl.'T08:00'],
            'berakhir' => [$tgl.'T11:00'],
        ]))->assertSessionHasErrors('tgllembur');

    expect(NewLemburStaff::count())->toBe(0);
});

it('mengizinkan HRGA backdate lebih dari H-1 untuk lembur staff', function () {
    $hrd = newlemburstaffUser('dept', 'HRGA');
    $tgl = now()->subDays(5)->toDateString();

    $this->actingAs($hrd)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload([
            'tgllembur' => $tgl,
            'mulai' => [$tgl.'T08:00'],
            'berakhir' => [$tgl.'T11:00'],
        ]))->assertRedirect(route('newlemburstaff.index'));

    expect(NewLemburStaff::count())->toBe(1);
});

it('melarang pengaju staff mengedit pengajuan milik user lain di departemen sama', function () {
    $userA = newlemburstaffUser('user', 'Produksi');
    $userB = newlemburstaffUser('user', 'Produksi');

    $this->actingAs($userA)->post(route('newlemburstaff.store'), newlemburstaffPayload());
    $header = NewLemburStaff::firstOrFail();

    expect($header->created_by)->toBe($userA->id);

    $this->actingAs($userB)->put(route('newlemburstaff.update', $header->id), newlemburstaffPayload([
        'namakaryawan' => ['Rudi Hartono'],
        'jabatan' => ['Staff Produksi'],
        'istirahat' => [0],
        'status' => null,
    ]))->assertRedirect(route('newlemburstaff.index'))
        ->assertSessionHas('access_denied_message', 'Anda hanya dapat mengubah pengajuan yang Anda buat sendiri.');

    expect($header->fresh()->details()->first()->namakaryawan)->toBe('Dewi Lestari');

    $this->actingAs($userB)
        ->followingRedirects()
        ->get(route('newlemburstaff.edit', $header->id))
        ->assertOk()
        ->assertSee('id="accessDeniedModal"', false)
        ->assertSee('Anda hanya dapat mengubah pengajuan yang Anda buat sendiri.');
});

it('pengaju staff dapat melihat pengajuan milik user lain di departemen yang sama', function () {
    $userA = newlemburstaffUser('user', 'Produksi');
    $userB = newlemburstaffUser('user', 'Produksi');

    $this->actingAs($userA)->post(route('newlemburstaff.store'), newlemburstaffPayload());

    $this->actingAs($userB)
        ->get(route('newlemburstaff.index'))
        ->assertOk()
        ->assertSee('Dewi Lestari');
});

it('kadept yang membuat lembur staff langsung berstatus Waiting List', function () {
    $kadept = newlemburstaffUser('kadept', 'Produksi');

    $this->actingAs($kadept)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload())
        ->assertRedirect(route('newlemburstaff.index'));

    expect(NewLemburStaff::firstOrFail()->details()->first()->status)->toBe('Waiting List');
});

it('HRD yang membuat lembur staff langsung berstatus Waiting List', function () {
    $hrd = newlemburstaffUser('dept', 'HRGA');

    $this->actingAs($hrd)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload())
        ->assertRedirect(route('newlemburstaff.index'));

    expect(NewLemburStaff::firstOrFail()->details()->first()->status)->toBe('Waiting List');
});

it('kadept mengedit Waiting dan Waiting List departemennya tanpa mengubah departemen lain', function () {
    $requester = newlemburstaffUser('user', 'Produksi');
    $date = now()->subDay()->toDateString();

    $this->actingAs($requester)->post(route('newlemburstaff.store'), newlemburstaffPayload([
        'namakaryawan' => ['Karyawan Produksi', 'Karyawan HRGA'],
        'departement' => ['Produksi', 'HRGA'],
        'jabatan' => ['Staff Produksi', 'Staff HRGA'],
        'mulai' => [$date.'T08:00', $date.'T09:00'],
        'istirahat' => [0, 0],
        'berakhir' => [$date.'T08:30', $date.'T09:30'],
    ]))->assertRedirect(route('newlemburstaff.index'));

    $header = NewLemburStaff::with('details')->firstOrFail();
    $otherDepartmentDetail = $header->details->firstWhere('departement', 'HRGA');
    $otherDepartmentDetail->update(['status' => 'Approve']);
    $kadept = newlemburstaffUser('kadept', 'Produksi');

    $this->actingAs($kadept)
        ->get(route('newlemburstaff.edit', $header->id))
        ->assertOk()
        ->assertViewHas('lembur', fn ($lembur) =>
            json_decode($lembur->namakaryawan, true) === ['Karyawan Produksi']
            && json_decode($lembur->departement, true) === ['Produksi']
        );

    $this->actingAs($kadept)->put(route('newlemburstaff.update', $header->id), newlemburstaffPayload([
        'namakaryawan' => ['Karyawan Produksi Diubah'],
        'departement' => ['Produksi'],
        'jabatan' => ['Staff Produksi'],
        'istirahat' => [0],
        'berakhir' => [$date.'T08:45'],
    ]))->assertRedirect(route('newlemburstaff.index'));

    $details = $header->fresh()->details;
    expect($details->firstWhere('departement', 'Produksi')->namakaryawan)->toBe('Karyawan Produksi Diubah')
        ->and($details->firstWhere('departement', 'HRGA')->namakaryawan)->toBe('Karyawan HRGA')
        ->and($details->firstWhere('departement', 'HRGA')->status)->toBe('Approve');

    $details->firstWhere('departement', 'Produksi')->update(['status' => 'Waiting List']);

    $this->actingAs($kadept)
        ->get(route('newlemburstaff.edit', $header->id))
        ->assertOk()
        ->assertViewHas('lembur', fn ($lembur) => $lembur->status === 'Waiting List');

    $this->actingAs($kadept)->put(route('newlemburstaff.update', $header->id), newlemburstaffPayload([
        'namakaryawan' => ['Karyawan Produksi Diubah Lagi'],
        'departement' => ['Produksi'],
        'jabatan' => ['Staff Produksi'],
        'istirahat' => [0],
        'berakhir' => [$date.'T08:50'],
    ]))->assertRedirect(route('newlemburstaff.index'));

    $details = $header->fresh()->details;
    expect($details->firstWhere('departement', 'Produksi')->namakaryawan)->toBe('Karyawan Produksi Diubah Lagi')
        ->and($details->firstWhere('departement', 'Produksi')->status)->toBe('Waiting List')
        ->and($details->firstWhere('departement', 'HRGA')->status)->toBe('Approve');
});

it('dept yang membuat lembur staff tetap berstatus Waiting', function () {
    $dept = newlemburstaffUser('dept', 'Produksi');

    $this->actingAs($dept)
        ->post(route('newlemburstaff.store'), newlemburstaffPayload())
        ->assertRedirect(route('newlemburstaff.index'));

    expect(NewLemburStaff::firstOrFail()->details()->first()->status)->toBe('Waiting');
});

it('dept dapat mengedit pengajuan staff miliknya saat Waiting', function () {
    $dept = newlemburstaffUser('dept', 'Produksi');

    $this->actingAs($dept)->post(route('newlemburstaff.store'), newlemburstaffPayload());
    $header = NewLemburStaff::firstOrFail();
    $originalDate = $header->tgllembur;
    $originalCommandGiver = $header->pemberiperintah;

    $this->actingAs($dept)->put(route('newlemburstaff.update', $header->id), newlemburstaffPayload([
        'namakaryawan' => ['Rudi Hartono'],
        'jabatan' => ['Staff Produksi'],
        'istirahat' => [30],
        'tgllembur' => now()->toDateString(),
        'pemberiperintah' => 'Pak Budi',
        'status' => null,
    ]))->assertRedirect(route('newlemburstaff.index'));

    $detail = $header->fresh()->details()->first();
    expect($detail->namakaryawan)->toBe('Rudi Hartono')
        ->and($header->fresh()->created_by)->toBe($dept->id)
        ->and($header->fresh()->tgllembur)->toBe($originalDate)
        ->and($header->fresh()->pemberiperintah)->toBe($originalCommandGiver);

    $editResponse = $this->actingAs($dept)
        ->get(route('newlemburstaff.edit', $header->id))
        ->assertOk()
        ->assertSee('value="'.$originalCommandGiver.'"', false);
    $this->assertMatchesRegularExpression('/<input id="tgllembur" type="date"[^>]*disabled[^>]*>/', $editResponse->getContent());
    $this->assertMatchesRegularExpression(
        '/<input type="hidden" name="tgllembur"\s+value="'.preg_quote($originalDate, '/').'">/',
        $editResponse->getContent()
    );
    $this->assertMatchesRegularExpression('/<input id="pemberiperintah" type="text"[^>]*readonly[^>]*>/', $editResponse->getContent());
});
