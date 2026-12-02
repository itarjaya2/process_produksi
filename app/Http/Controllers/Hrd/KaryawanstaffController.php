<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Departemen;
use App\Models\Karyawanstaff;
use App\Models\OnboardingTask;
use App\Models\OffboardingTask;
use App\Models\TrainingParticipant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class KaryawanstaffController extends Controller
{
    // Alur: hitung ringkasan status, terapkan pencarian/filter/urutan, lalu tampilkan daftar berhalaman.
    public function index(Request $request)
    {
        // Siapkan jumlah karyawan untuk ringkasan status di halaman daftar.
        $totalKaryawan = Karyawanstaff::count();
        $totalKaryawanAktif = Karyawanstaff::where('status', 'AKTIF')->count();
        $totalKaryawanOnboarding = Karyawanstaff::where('status', 'ONBOARDING')->count();
        $totalKaryawanOffboarding = Karyawanstaff::where('status', 'OFFBOARDING')->count();
        $totalKaryawanNonaktif = Karyawanstaff::whereIn('status', ['TIDAK AKTIF', 'TIDAKAKTIF'])->count();

        // Ambil jumlah task onboarding dan offboarding untuk setiap karyawan.
        $query = Karyawanstaff::query()->withCount([
            'onboardingAssignments as onboarding_tasks_count',
            'onboardingAssignments as onboarding_tasks_completed_count' => function ($query) {
                $query->where('status', 'selesai');
            },
            'offboardingAssignments as offboarding_tasks_count',
            'offboardingAssignments as offboarding_tasks_completed_count' => function ($query) {
                $query->where('status', 'selesai');
            },
        ]);
        if ($request->filled('search')) {
            // Cari berdasarkan ID, nama, departemen, NPK, atau jabatan.
            $searchValue = trim($request->input('search'));

            $query->where(function ($q) use ($searchValue) {
                $q->where('id', $searchValue)
                    ->orWhere('nama', 'like', '%'.$searchValue.'%')
                    ->orWhere('departement', 'like', '%'.$searchValue.'%')
                    ->orWhere('npk', 'like', '%'.$searchValue.'%')
                    ->orWhere('jabatan', 'like', '%'.$searchValue.'%');
            });
        }

        $status = $request->input('status', null);
        // Terapkan filter status dan departemen jika dipilih.
        if ($status === 'ONBOARDING') {
            $query->where('status', 'ONBOARDING');
        } elseif ($status === 'OFFBOARDING') {
            $query->where('status', 'OFFBOARDING');
        } elseif (in_array($status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true)) {
            $query->whereIn('status', ['TIDAKAKTIF', 'TIDAK AKTIF']);
        } elseif ($status === 'AKTIF') {
            $query->where('status', 'AKTIF');
        }
        $departement = $request->input('departement', null);
        if ($departement) {
            $query->where('departement', $departement);
        }

        $contractSortApplied = $this->applyContractFilter($query, $request);

        // Urutkan daftar berdasarkan ID atau nama sesuai pilihan.
        $sortBy = $request->input('sort_by', null);
        if (! $contractSortApplied) {
            if (! $sortBy) {
                $query->orderBy('id');
            } elseif ($sortBy == 'asc') {
                $query->orderBy('id');
            } elseif ($sortBy == 'desc') {
                $query->orderByDesc('id');
            } elseif ($sortBy == 'ascnama') {
                $query->orderBy('nama');
            } elseif ($sortBy == 'descnama') {
                $query->orderByDesc('nama');
            }
        }

        $karyawanstaffs = $query->paginate(15)->withQueryString();
        $departements = Departemen::query()->orderBy('nama_departemen')->pluck('nama_departemen');

        return view('role.hrd.karyawanstaff.karyawanstaffdept.listkaryawan', compact(
            'karyawanstaffs',
            'totalKaryawan',
            'totalKaryawanAktif',
            'totalKaryawanOnboarding',
            'totalKaryawanOffboarding',
            'totalKaryawanNonaktif',
            'departements'
        ));
    }

    // Alur: terapkan filter daftar yang sama, tulis semua hasil ke Excel, lalu unduh file.
    public function export(Request $request)
    {
        $query = Karyawanstaff::query();
        if ($request->filled('search')) {
            $searchValue = trim($request->input('search'));
            $query->where(function ($query) use ($searchValue) {
                $query->where('id', $searchValue)
                    ->orWhere('nama', 'like', '%'.$searchValue.'%')
                    ->orWhere('departement', 'like', '%'.$searchValue.'%')
                    ->orWhere('npk', 'like', '%'.$searchValue.'%')
                    ->orWhere('jabatan', 'like', '%'.$searchValue.'%');
            });
        }

        $status = $request->input('status');
        if ($status === 'ONBOARDING') {
            $query->where('status', 'ONBOARDING');
        } elseif ($status === 'OFFBOARDING') {
            $query->where('status', 'OFFBOARDING');
        } elseif (in_array($status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true)) {
            $query->whereIn('status', ['TIDAKAKTIF', 'TIDAK AKTIF']);
        } elseif ($status === 'AKTIF') {
            $query->where('status', 'AKTIF');
        }

        if ($request->filled('departement')) {
            $query->where('departement', $request->input('departement'));
        }

        $contractSortApplied = $this->applyContractFilter($query, $request);
        if (! $contractSortApplied) {
            switch ($request->input('sort_by')) {
                case 'asc':
                    $query->orderBy('id');
                    break;
                case 'desc':
                    $query->orderByDesc('id');
                    break;
                case 'ascnama':
                    $query->orderBy('nama');
                    break;
                case 'descnama':
                    $query->orderByDesc('nama');
                    break;
                default:
                    $query->orderBy('id');
                    break;
            }
        }

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Karyawan Staff');
        $sheet->fromArray([
            'ID', 'NAMA', 'NPK', 'DEPARTEMEN', 'JABATAN',
            'MULAI KONTRAK', 'KONTRAK BERAKHIR', 'SISA KONTRAK', 'STATUS',
        ], null, 'A1');
        $sheet->getStyle('A1:I1')->getFont()->setBold(true);
        $sheet->getStyle('A1:I1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A1:I1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getStyle('A1:I1')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A1:I1')->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E9EFF7');
        $sheet->getRowDimension(1)->setRowHeight(30);

        $row = 2;
        $query->chunk(500, function ($karyawanstaffs) use ($sheet, &$row): void {
            foreach ($karyawanstaffs as $karyawanstaff) {
                $contractEndDate = $karyawanstaff->kontrak_berakhir
                    ? \Illuminate\Support\Carbon::parse($karyawanstaff->kontrak_berakhir)->startOfDay()
                    : null;
                $contractDaysRemaining = $contractEndDate
                    ? today()->diffInDays($contractEndDate, false)
                    : null;
                $remainingContract = match (true) {
                    $contractDaysRemaining === null => 'Tidak ditentukan',
                    $contractDaysRemaining < 0 => 'Kontrak Berakhir',
                    $contractDaysRemaining == 0 => 'Berakhir hari ini',
                    default => ((int) $contractDaysRemaining).' hari',
                };
                $values = [
                    'B' => (string) $karyawanstaff->nama,
                    'C' => (string) ($karyawanstaff->npk ?? ''),
                    'D' => (string) ($karyawanstaff->departement ?? ''),
                    'E' => (string) ($karyawanstaff->jabatan ?? ''),
                    'F' => $karyawanstaff->tmk
                        ? \Illuminate\Support\Carbon::parse($karyawanstaff->tmk)->format('d-m-Y')
                        : '',
                    'G' => $karyawanstaff->kontrak_berakhir
                        ? $contractEndDate->format('d-m-Y')
                        : '',
                    'H' => $remainingContract,
                    'I' => (string) ($karyawanstaff->status ?? ''),
                ];
                $sheet->fromArray([
                    $karyawanstaff->id,
                    $values['B'],
                    $values['C'],
                    $values['D'],
                    $values['E'],
                    $values['F'],
                    $values['G'],
                    $values['H'],
                    $values['I'],
                ], null, 'A'.$row);
                foreach ($values as $column => $value) {
                    $sheet->setCellValueExplicit($column.$row, $value, DataType::TYPE_STRING);
                }
                $row++;
            }
        });

        $sheet->freezePane('A2');
        foreach (range('A', 'I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'karyawan-staff-'.now()->format('Ymd-His').'.xlsx';

        return response()->streamDownload(
            static fn () => $writer->save('php://output'),
            $filename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }

    // Terapkan filter jatuh tempo atau urutan sisa kontrak berdasarkan tanggal kontrak berakhir.
    private function applyContractFilter(Builder $query, Request $request): bool
    {
        // Ambil pilihan filter dari form daftar atau parameter export.
        $filter = $request->input('contract_filter');
        $sortByRemainingDays = in_array($filter, ['remaining_asc', 'remaining_desc'], true);

        // Jika filter kontrak tidak dipilih, biarkan pengurutan daftar yang biasa berjalan.
        if (! in_array($filter, ['ending_soon', 'expired'], true) && ! $sortByRemainingDays) {
            return false;
        }

        // Pilih rumus selisih hari sesuai database yang sedang digunakan.
        $driver = DB::connection()->getDriverName();
        if ($driver === 'sqlite') {
            $remainingDaysSql = 'CAST(julianday(kontrak_berakhir) - julianday(?) AS INTEGER)';
        } elseif ($driver === 'mysql') {
            $remainingDaysSql = 'DATEDIFF(kontrak_berakhir, ?)';
        } else {
            throw new RuntimeException('Penghitungan sisa kontrak tidak didukung untuk driver database ini.');
        }

        $today = today()->toDateString();

        if ($filter === 'ending_soon') {
            // Ambil kontrak dengan sisa hari nonnegatif dan kurang dari 30 hari.
            $query->whereNotNull('kontrak_berakhir')
                ->whereRaw('('.$remainingDaysSql.') >= 0 AND ('.$remainingDaysSql.') < 30', [$today, $today])
                // Urutkan hasil mulai dari sisa hari paling sedikit.
                ->orderByRaw($remainingDaysSql.' ASC', [$today])
                ->orderBy('id');

            return true;
        }

        if ($filter === 'expired') {
            // Tampilkan hanya kontrak yang tanggal akhirnya sudah lewat; hari ini belum termasuk.
            $query->whereNotNull('kontrak_berakhir')
                ->whereRaw($remainingDaysSql.' < 0', [$today])
                ->orderByRaw($remainingDaysSql.' ASC', [$today])
                ->orderBy('id');

            return true;
        }

        if ($filter === 'remaining_asc') {
            // Jangan masukkan kontrak yang sudah lewat; tanggal akhir hari ini tetap ikut.
            // Kontrak tanpa tanggal akhir tetap ditampilkan di urutan paling bawah.
            $query->where(function ($contractQuery) use ($remainingDaysSql, $today) {
                $contractQuery->whereNull('kontrak_berakhir')
                    ->orWhereRaw($remainingDaysSql.' >= 0', [$today]);
            });
        }

        // Letakkan kontrak tanpa tanggal akhir di bawah, lalu urutkan sisa hari sesuai pilihan.
        $query->orderByRaw('CASE WHEN kontrak_berakhir IS NULL THEN 1 ELSE 0 END');
        $direction = $filter === 'remaining_asc' ? 'ASC' : 'DESC';
        $query->orderByRaw($remainingDaysSql.' '.$direction, [$today])->orderBy('id');

        return true;
    }

    // Alur: validasi data, simpan karyawan beserta task onboarding aktif, lalu buka halaman detail.
    public function store(Request $request)
    {
        // Validasi data dasar karyawan sebelum disimpan.
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'npk' => [
                'required',
                'string',
                'max:100',
                Rule::unique('karyawanstaffs', 'npk'),
                Rule::unique('karyawans', 'npk'),
            ],
            'departement' => ['required', 'string', 'exists:departemens,nama_departemen'],
            'jabatan' => ['required', 'string', 'max:255'],
            'tmk' => ['required', 'date'],
            'kontrak_berakhir' => ['nullable', 'date', 'after_or_equal:tmk'],
            'dokumen_kontrak' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        // Simpan karyawan dan task onboarding aktif sebagai satu transaksi.
        $documentPath = null;
        try {
            $karyawanstaff = DB::transaction(function () use ($validated, &$documentPath) {
                $karyawanstaff = new Karyawanstaff;
                $karyawanstaff->nama = $validated['nama'];
                $karyawanstaff->status = 'ONBOARDING';
                $karyawanstaff->npk = $validated['npk'];
                $karyawanstaff->tmk = $validated['tmk'];
                $karyawanstaff->kontrak_berakhir = $validated['kontrak_berakhir'] ?? null;
                $karyawanstaff->jabatan = $validated['jabatan'];
                $karyawanstaff->departement = $validated['departement'];
                $karyawanstaff->save();

                if (isset($validated['dokumen_kontrak'])) {
                    $documentPath = $validated['dokumen_kontrak']
                        ->store("employee-contracts/staff/{$karyawanstaff->id}", 'local');
                    if (! is_string($documentPath)) {
                        throw new RuntimeException('Dokumen kontrak gagal disimpan.');
                    }
                    $karyawanstaff->dokumen_kontrak = $documentPath;
                    $karyawanstaff->save();
                }

                $activeTaskAssignments = OnboardingTask::query()
                    ->where('is_active', true)
                    ->get(['id'])
                    ->map(fn (OnboardingTask $task) => [
                        'onboarding_task_id' => $task->id,
                        'status' => 'belum selesai',
                    ])
                    ->all();

                // Berikan semua task onboarding aktif kepada karyawan baru.
                $karyawanstaff->onboardingAssignments()->createMany($activeTaskAssignments);

                return $karyawanstaff;
            });
        } catch (\Throwable $exception) {
            if ($documentPath && Storage::disk('local')->exists($documentPath)
                && ! Storage::disk('local')->delete($documentPath)) {
                throw new RuntimeException('Dokumen kontrak gagal dibersihkan setelah pembuatan dibatalkan.', 0, $exception);
            }

            throw $exception;
        }

        return redirect()->route('staff.show', $karyawanstaff->id)
            ->with('success', 'Karyawan berhasil dibuat beserta task onboarding aktif.');

    }

    // Alur: cari karyawan dan siapkan data departemen serta aset untuk formulir edit.
    public function edit($id)
    {
        // Muat data relasi yang dibutuhkan oleh formulir edit.
        $karyawanstaff = Karyawanstaff::with(['personal', 'facilities.asset'])->findOrFail($id);
        $departements = Departemen::query()->orderBy('nama_departemen')->pluck('nama_departemen');
        $assets = Asset::query()->orderBy('name')->get(['id', 'name', 'code']);

        return view('role.hrd.karyawanstaff.karyawanstaffdept.editkaryawan', compact(
            'karyawanstaff',
            'departements',
            'assets'
        ));
    }

    // Alur: muat profil dan relasi karyawan, siapkan aset serta task yang belum diberikan, lalu tampilkan detail.
    public function show($id)
    {
        // Muat profil, fasilitas, task, dan riwayat training untuk halaman detail.
        $karyawanstaff = Karyawanstaff::with([
            'personal',
            'facilities.asset',
            'onboardingAssignments.onboardingTask',
            'offboardingAssignments.offboardingTask',
            'offboardingRecord',
            'trainingParticipants.training',
        ])->findOrFail($id);
        $offboardingRecord = $karyawanstaff->offboardingRecord;
        $assets = Asset::query()->orderBy('name')->get(['id', 'name', 'code']);
        $availableOnboardingTasks = OnboardingTask::query()
            ->where('is_active', true)
            ->whereDoesntHave('assignments', function ($query) use ($karyawanstaff) {
                $query->where('karyawanstaff_id', $karyawanstaff->id);
            })
            ->orderBy('nama_task')
            ->get();
        // Tampilkan hanya task aktif yang belum ditugaskan kepada karyawan.
        $availableOffboardingTasks = OffboardingTask::query()
            ->where('is_active', true)
            ->whereDoesntHave('assignments', function ($query) use ($karyawanstaff) {
                $query->where('karyawanstaff_id', $karyawanstaff->id);
            })
            ->orderBy('nama_task')
            ->get();

        return view('role.hrd.karyawanstaff.karyawanstaffdept.detailkaryawan', compact(
            'karyawanstaff',
            'assets',
            'availableOnboardingTasks',
            'availableOffboardingTasks',
            'offboardingRecord'
        ));
    }

    // Alur: pastikan path dokumen berada di folder karyawan ini dan file tersedia, lalu kirim file kontrak.
    public function contractDocument(Karyawanstaff $karyawanstaff)
    {
        $directory = "employee-contracts/staff/{$karyawanstaff->id}";
        $path = $karyawanstaff->dokumen_kontrak;
        $filename = is_string($path) ? substr($path, strlen($directory.'/')) : '';
        abort_unless(
            is_string($path)
                && str_starts_with($path, $directory.'/')
                && $filename !== ''
                && ! str_contains($filename, '/')
                && ! str_contains($filename, '\\')
                && Storage::disk('local')->exists($path),
            404
        );

        return response()->file(Storage::disk('local')->path($path));
    }

    // Alur: validasi data aset, tautkan aset ke karyawan, lalu kembali ke halaman detail.
    public function storeFacility(Request $request, Karyawanstaff $karyawanstaff)
    {
        // Validasi lalu tautkan aset yang diberikan kepada karyawan.
        $validated = $request->validate([
            'asset_id' => ['required', 'integer', 'exists:assets,id'],
            'tanggal_pemberian' => ['nullable', 'date'],
            'kondisi' => ['nullable', 'string', 'max:50'],
            'tanggal_pengembalian' => ['nullable', 'date', 'after_or_equal:tanggal_pemberian'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ]);

        $karyawanstaff->facilities()->create($validated);

        return redirect()->route('staff.show', $karyawanstaff)
            ->with('success', 'Asset berhasil ditautkan ke karyawan.');
    }

    // Alur: pastikan data training milik karyawan, cek status, validasi hasil, lalu simpan.
    public function updateTrainingParticipant(
        Request $request,
        Karyawanstaff $karyawanstaff,
        TrainingParticipant $trainingParticipant
    ) {
        // Pastikan hasil training memang milik karyawan pada URL.
        abort_unless($trainingParticipant->karyawanstaff_id === $karyawanstaff->id, 404);

        // Hasil training tidak dapat diubah setelah karyawan dinonaktifkan.
        if (in_array($karyawanstaff->status, ['TIDAK AKTIF', 'TIDAKAKTIF'], true)) {
            return redirect()->back()
                ->withErrors(['training' => 'Hasil training tidak dapat diubah karena karyawan sudah tidak aktif.']);
        }

        $validated = $request->validate([
            'nilai_pre_test' => ['required', 'numeric', 'between:0,100'],
            'nilai_post_test' => ['required', 'numeric', 'between:0,100'],
            'hasil_training' => ['required', 'string', 'max:5000'],
        ]);

        $attributes = [
            'nilai_pre_test' => $validated['nilai_pre_test'],
            'nilai_post_test' => $validated['nilai_post_test'],
            'hasil_training' => $validated['hasil_training'],
        ];
        $trainingParticipant->update($attributes);

        return redirect()->route('staff.show', $karyawanstaff)
            ->with('success', 'Isian training karyawan berhasil diperbarui.');
    }

    // Alur: validasi data, simpan dokumen baru bila ada, perbarui profil dalam transaksi,
    // lalu bersihkan dokumen lama setelah perubahan berhasil.
    public function update(Request $request, $id)
    {
        $karyawanstaff = Karyawanstaff::findOrFail($id);
        // Batasi perubahan status sesuai tahapan status karyawan saat ini.
        $validator = Validator::make($request->all(), [
            'nama' => ['required', 'string', 'max:255'],
            'npk' => ['required', 'string', 'max:100'],
            'departement' => ['required', 'string', 'exists:departemens,nama_departemen'],
            'jabatan' => ['required', 'string', 'max:255'],
            'tmk' => ['required', 'date'],
            'kontrak_berakhir' => [
                'nullable',
                Rule::requiredIf($karyawanstaff->status === 'OFFBOARDING'),
                'date',
                'after_or_equal:tmk',
            ],
            'dokumen_kontrak' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'status' => [
                'required',
                Rule::in($karyawanstaff->status === 'OFFBOARDING'
                    ? ['OFFBOARDING']
                    : ($karyawanstaff->status === 'AKTIF'
                        ? ['AKTIF', 'TIDAK AKTIF', 'TIDAKAKTIF']
                        : ($karyawanstaff->status === 'ONBOARDING'
                            ? ['ONBOARDING', 'TIDAK AKTIF', 'TIDAKAKTIF']
                            : ['ONBOARDING', 'AKTIF', 'TIDAK AKTIF', 'TIDAKAKTIF']))),
            ],
            'profile' => ['nullable', 'array'],
            'profile.personal' => ['nullable', 'array'],
            'profile.personal.nik' => ['nullable', 'string', 'max:100'],
            'profile.personal.birth_place' => ['nullable', 'string', 'max:100'],
            'profile.personal.birth_date' => ['nullable', 'date'],
            'profile.personal.gender' => ['nullable', 'string', 'max:50'],
            'profile.personal.marital_status' => ['nullable', 'string', 'max:30'],
            'profile.personal.religion' => ['nullable', 'string', 'max:50'],
            'profile.personal.blood_type' => ['nullable', 'string', 'max:5'],
            'profile.personal.phone' => ['nullable', 'string', 'max:20'],
            'profile.personal.email' => ['nullable', 'email', 'max:255'],
            'profile.personal.address' => ['nullable', 'string', 'max:2000'],
            'profile.personal.ktp_address' => ['nullable', 'string', 'max:2000'],
            'profile.personal.emergency_name' => ['nullable', 'string', 'max:255'],
            'profile.personal.emergency_relationship' => ['nullable', 'string', 'max:100'],
            'profile.personal.emergency_phone' => ['nullable', 'string', 'max:50'],
            'profile.personal.bank_name' => ['nullable', 'string', 'max:100'],
            'profile.personal.bank_branch' => ['nullable', 'string', 'max:100'],
            'profile.personal.bank_account_number' => ['nullable', 'string', 'max:50'],
            'profile.personal.bank_account_name' => ['nullable', 'string', 'max:255'],
            'profile.personal.education' => ['nullable', 'string', 'max:255'],
            'profile.personal.experience' => ['nullable', 'string', 'max:255'],
            'profile.personal.additional_information' => ['nullable', 'string', 'max:255'],
            'profile.facilities' => ['nullable', 'array', 'max:50'],
            'profile.facilities.*' => ['array'],
            'profile.facilities.*.id' => [
                'nullable',
                'integer',
                Rule::exists('facilities', 'id')->where('karyawanstaff_id', $karyawanstaff->id),
            ],
            'profile.facilities.*.asset_id' => ['nullable', 'integer', 'exists:assets,id'],
            'profile.facilities.*.tanggal' => ['nullable', 'date'],
            'profile.facilities.*.kondisi' => ['nullable', 'string', 'max:50'],
            'profile.facilities.*.tanggal_pengembalian' => ['nullable', 'date'],
            'profile.facilities.*.catatan' => ['nullable', 'string', 'max:2000'],
        ]);
        // Jika detail serah terima diisi, aset wajib dipilih.
        $validator->after(function ($validator) use ($request, $karyawanstaff) {
            foreach ($request->input('profile.facilities', []) as $index => $facility) {
                if (! is_array($facility)) {
                    continue;
                }

                $hasOtherValue = collect($facility)
                    ->except('id', 'asset_id')
                    ->contains(fn ($value) => filled($value));

                if ($hasOtherValue && blank($facility['asset_id'] ?? null)) {
                    $validator->errors()->add(
                        "profile.facilities.{$index}.asset_id",
                        'Pilih asset jika data serah terima lainnya diisi.'
                    );
                }
            }
        });
        $validated = $validator->validate();

        $documentDirectory = "employee-contracts/staff/{$karyawanstaff->id}";
        $previousDocumentPath = $karyawanstaff->dokumen_kontrak;
        $newDocumentPath = null;
        if ($request->hasFile('dokumen_kontrak')) {
            $newDocumentPath = $request->file('dokumen_kontrak')->store($documentDirectory, 'local');
            if (! is_string($newDocumentPath)) {
                throw new RuntimeException('Dokumen kontrak gagal disimpan.');
            }
            $karyawanstaff->dokumen_kontrak = $newDocumentPath;
        }

        // Samakan format status lama sebelum menyimpan data utama karyawan.
        $karyawanstaff->nama = $validated['nama'];
        $karyawanstaff->status = $validated['status'] === 'TIDAKAKTIF'
            ? 'TIDAK AKTIF'
            : $validated['status'];
        $karyawanstaff->npk = $validated['npk'];
        $karyawanstaff->tmk = $validated['tmk'];
        $karyawanstaff->kontrak_berakhir = $validated['kontrak_berakhir'] ?? null;
        $karyawanstaff->jabatan = $validated['jabatan'];
        $karyawanstaff->departement = $validated['departement'];

        // Perbarui data karyawan, profil pribadi, dan fasilitas secara atomik.
        try {
            DB::transaction(function () use ($karyawanstaff, $validated) {
                $karyawanstaff->save();

                if ($karyawanstaff->status === 'OFFBOARDING') {
                    $karyawanstaff->offboardingRecord()->update([
                        'tanggal_kerja_terakhir' => $karyawanstaff->kontrak_berakhir,
                    ]);
                }

                if (array_key_exists('personal', $validated['profile'] ?? [])) {
                    // Buat atau perbarui satu data profil pribadi karyawan.
                    $personal = $validated['profile']['personal'];
                    $karyawanstaff->personal()->updateOrCreate([], [
                        'nik' => $personal['nik'] ?? null,
                        'tempat_lahir' => $personal['birth_place'] ?? null,
                        'tanggal_lahir' => $personal['birth_date'] ?? null,
                        'jenis_kelamin' => $personal['gender'] ?? null,
                        'status_pernikahan' => $personal['marital_status'] ?? null,
                        'agama' => $personal['religion'] ?? null,
                        'golongan_darah' => $personal['blood_type'] ?? null,
                        'no_telepon' => $personal['phone'] ?? null,
                        'email_pribadi' => $personal['email'] ?? null,
                        'alamat' => $personal['address'] ?? null,
                        'alamat_ktp' => $personal['ktp_address'] ?? null,
                        'nama_kontak_darurat' => $personal['emergency_name'] ?? null,
                        'hubungan_kontak_darurat' => $personal['emergency_relationship'] ?? null,
                        'telepon_kontak_darurat' => $personal['emergency_phone'] ?? null,
                        'nama_bank' => $personal['bank_name'] ?? null,
                        'cabang_bank' => $personal['bank_branch'] ?? null,
                        'nomor_rekening' => $personal['bank_account_number'] ?? null,
                        'nama_pemilik_rekening' => $personal['bank_account_name'] ?? null,
                        'pendidikan' => $personal['education'] ?? null,
                        'pengalaman_kerja' => $personal['experience'] ?? null,
                        'informasi_tambahan' => $personal['additional_information'] ?? null,
                    ]);
                }

                $facilityRows = array_values(array_filter(
                    $validated['profile']['facilities'] ?? [],
                    fn ($row) => collect($row)
                        ->except('id', 'asset_id')
                        ->contains(fn ($value) => filled($value))
                        || filled($row['asset_id'] ?? null)
                ));
                $submittedFacilityIds = collect($facilityRows)
                    ->pluck('id')
                    ->filter()
                    ->all();

                // Hapus fasilitas lama yang tidak lagi dikirim dari formulir.
                $facilitiesToDelete = $karyawanstaff->facilities();
                if ($submittedFacilityIds) {
                    $facilitiesToDelete->whereNotIn('id', $submittedFacilityIds);
                }
                $facilitiesToDelete->delete();

                foreach ($facilityRows as $facility) {
                    // Perbarui fasilitas yang sudah ada atau buat data baru.
                    $attributes = [
                        'asset_id' => $facility['asset_id'] ?? null,
                        'tanggal_pemberian' => $facility['tanggal'] ?? null,
                        'kondisi' => $facility['kondisi'] ?? null,
                        'tanggal_pengembalian' => $facility['tanggal_pengembalian'] ?? null,
                        'keterangan' => $facility['catatan'] ?? null,
                    ];

                    if (! empty($facility['id'])) {
                        $karyawanstaff->facilities()->whereKey($facility['id'])->update($attributes);
                    } else {
                        $karyawanstaff->facilities()->create($attributes);
                    }
                }
            });
        } catch (\Throwable $exception) {
            if ($newDocumentPath && Storage::disk('local')->exists($newDocumentPath)
                && ! Storage::disk('local')->delete($newDocumentPath)) {
                throw new RuntimeException('Dokumen kontrak baru gagal dibersihkan setelah perubahan dibatalkan.', 0, $exception);
            }

            throw $exception;
        }

        if ($newDocumentPath && $previousDocumentPath && $previousDocumentPath !== $newDocumentPath) {
            $this->deleteContractDocument($previousDocumentPath, $documentDirectory);
        }

        return redirect()->route('staff.show', $karyawanstaff->id)
            ->with('success', 'Profil karyawan berhasil diperbarui.');
    }

    // Hapus dokumen lama hanya jika path berada di folder kontrak staff yang diharapkan.
    private function deleteContractDocument(string $path, string $directory): void
    {
        $prefix = $directory.'/';
        $filename = substr($path, strlen($prefix));
        if (! str_starts_with($path, $prefix) || $filename === ''
            || str_contains($filename, '/') || str_contains($filename, '\\')) {
            throw new RuntimeException('Path dokumen kontrak lama tidak valid.');
        }

        if (Storage::disk('local')->exists($path) && ! Storage::disk('local')->delete($path)) {
            throw new RuntimeException('Dokumen kontrak lama gagal dihapus.');
        }
    }
}
