<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\Karyawanstaff;
use App\Models\Training;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class TrainingController extends Controller
{
    public function index(Request $request)
    {
        $totalTraining = Training::count();

        $query = Training::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($query) use ($search) {
                $query->where('nama_pelatihan', 'like', '%'.$search.'%')
                    ->orWhere('tema', 'like', '%'.$search.'%');
            });
        }

        $trainings = $query
            ->with('participants:id,training_id,karyawanstaff_id,karyawan_id')
            ->orderByDesc('tanggal_aktual')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $karyawanstaffs = Karyawanstaff::query()
            ->where('status', 'AKTIF')
            ->orderBy('nama')
            ->get(['id', 'nama', 'npk', 'departement']);
        $karyawans = Karyawan::query()
            ->where('status', 'AKTIF')
            ->orderBy('nama')
            ->get(['id', 'nama', 'npk', 'departement']);

        return view('role.hrd.training.index', compact('trainings', 'totalTraining', 'karyawanstaffs', 'karyawans'));
    }

    public function show(Training $training): View
    {
        $training->load([
            'participants' => fn ($query) => $query
                ->with(['karyawanstaff', 'karyawan'])
                ->orderBy('id'),
        ]);

        $preTestAverage = $training->participants
            ->pluck('nilai_pre_test')
            ->filter(fn ($score) => $score !== null)
            ->average();
        $postTestAverage = $training->participants
            ->pluck('nilai_post_test')
            ->filter(fn ($score) => $score !== null)
            ->average();

        return view('role.hrd.training.show', compact(
            'training',
            'preTestAverage',
            'postTestAverage'
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTraining($request, 'create');
        $staffIds = $validated['karyawanstaff_ids'] ?? [];
        $employeeIds = $validated['karyawan_ids'] ?? [];
        unset($validated['_form']);
        unset($validated['karyawanstaff_ids'], $validated['karyawan_ids']);

        if ($request->hasFile('silabus')) {
            $validated['silabus'] = $this->storeSilabus($request->file('silabus'));
        }

        $training = DB::transaction(function () use ($validated, $staffIds, $employeeIds) {
            $training = Training::create($validated);
            $training->participants()->createMany(
                collect($staffIds)->map(fn ($id) => ['karyawanstaff_id' => $id])
                    ->concat(collect($employeeIds)->map(fn ($id) => ['karyawan_id' => $id]))
                    ->all()
            );

            return $training;
        });

        return redirect()->route('training.show', $training)
            ->with('success', 'Data training berhasil ditambahkan.');
    }

    public function update(Request $request, Training $training)
    {
        $validated = $this->validateTraining($request, 'edit');
        $staffIds = $validated['karyawanstaff_ids'] ?? [];
        $employeeIds = $validated['karyawan_ids'] ?? [];
        unset($validated['_form']);
        unset($validated['karyawanstaff_ids'], $validated['karyawan_ids']);

        $previousSilabus = $training->silabus;
        if ($request->hasFile('silabus')) {
            $validated['silabus'] = $this->storeSilabus($request->file('silabus'));
        }

        DB::transaction(function () use ($training, $validated, $staffIds, $employeeIds): void {
            $training->update($validated);

            $participants = $training->participants()
                ->with(['karyawanstaff:id,status', 'karyawan:id,status'])
                ->get();
            $staffIds = collect($staffIds)->map(fn ($id) => (int) $id)->all();
            $employeeIds = collect($employeeIds)->map(fn ($id) => (int) $id)->all();
            foreach ($participants as $participant) {
                $isActive = $participant->karyawanstaff_id !== null
                    ? $participant->karyawanstaff?->status === 'AKTIF'
                    : $participant->karyawan?->status === 'AKTIF';
                $isSelected = $participant->karyawanstaff_id !== null
                    ? in_array((int) $participant->karyawanstaff_id, $staffIds, true)
                    : in_array((int) $participant->karyawan_id, $employeeIds, true);
                if ($isActive && ! $isSelected) {
                    $participant->delete();
                }
            }

            $existingStaffIds = $participants->filter(fn ($participant) => $participant->karyawanstaff_id !== null)->pluck('karyawanstaff_id')
                ->map(fn ($id) => (int) $id)->all();
            $existingEmployeeIds = $participants->filter(fn ($participant) => $participant->karyawan_id !== null)->pluck('karyawan_id')
                ->map(fn ($id) => (int) $id)->all();

            $training->participants()->createMany(
                collect($staffIds)->diff($existingStaffIds)->map(fn ($id) => ['karyawanstaff_id' => $id])
                    ->concat(collect($employeeIds)->diff($existingEmployeeIds)->map(fn ($id) => ['karyawan_id' => $id]))
                    ->all()
            );
        });

        if (isset($validated['silabus']) && $previousSilabus) {
            $this->deleteSilabus($previousSilabus);
        }

        return redirect()->route('training.index', $request->query())
            ->with('success', 'Data training berhasil diperbarui.');
    }

    public function destroy(Training $training)
    {
        $silabus = $training->silabus;
        $training->delete();

        if ($silabus) {
            $this->deleteSilabus($silabus);
        }

        return redirect()->route('training.index', request()->query())
            ->with('success', 'Data training berhasil dihapus.');
    }

    private function validateTraining(Request $request, string $form): array
    {
        $validator = Validator::make($request->all(), [
            '_form' => ['required', Rule::in([$form])],
            'nama_pelatihan' => ['required', 'string', 'max:255'],
            'tema' => ['nullable', 'string', 'max:255'],
            'tanggal_aktual' => ['required', 'date'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'silabus' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'karyawanstaff_ids' => ['nullable', 'array'],
            'karyawanstaff_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('karyawanstaffs', 'id')->where('status', 'AKTIF'),
            ],
            'karyawan_ids' => ['nullable', 'array'],
            'karyawan_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('karyawans', 'id')->where('status', 'AKTIF'),
            ],
        ]);

        $validator->after(function ($validator) use ($request): void {
            if (empty($request->input('karyawanstaff_ids')) && empty($request->input('karyawan_ids'))) {
                $validator->errors()->add('karyawanstaff_ids', 'Pilih minimal satu peserta training.');
            }
        });

        return $validator->validate();
    }

    private function storeSilabus(UploadedFile $file): string
    {
        $path = $file->store('training/silabus', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('File silabus gagal disimpan.');
        }

        return $path;
    }

    private function deleteSilabus(string $path): void
    {
        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('File silabus gagal dihapus.');
        }
    }
}
