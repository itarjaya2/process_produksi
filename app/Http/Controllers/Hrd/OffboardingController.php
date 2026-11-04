<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Karyawanstaff;
use App\Models\OffboardingTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OffboardingController extends Controller
{
    public function index(): View
    {
        $offboardingTasks = OffboardingTask::query()
            ->withCount('assignments')
            ->orderBy('nama_task')
            ->get();

        $offboardingStaffs = Karyawanstaff::query()
            ->where('status', 'OFFBOARDING')
            ->with('offboardingRecord')
            ->withCount([
                'offboardingAssignments as tasks_count',
                'offboardingAssignments as tasks_completed_count' => fn ($query) => $query->where('status', 'selesai'),
            ])
            ->orderBy('nama')
            ->get();

        return view('role.hrd.offboarding.index', compact('offboardingTasks', 'offboardingStaffs'));
    }

    public function storeTask(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_task' => ['required', 'string', 'max:255', Rule::unique('offboarding_tasks', 'nama_task')],
        ]);

        OffboardingTask::create($validated);

        return redirect()->route('offboarding.index')->with('success', 'Task offboarding berhasil ditambahkan.');
    }

    public function updateTask(Request $request, OffboardingTask $offboardingTask): RedirectResponse
    {
        $validated = $request->validate([
            'nama_task' => [
                'required',
                'string',
                'max:255',
                Rule::unique('offboarding_tasks', 'nama_task')->ignore($offboardingTask->id),
            ],
        ]);

        $offboardingTask->update($validated);

        return redirect()->route('offboarding.index')->with('success', 'Task offboarding berhasil diperbarui.');
    }

    public function toggleTask(OffboardingTask $offboardingTask): RedirectResponse
    {
        $offboardingTask->update(['is_active' => ! $offboardingTask->is_active]);

        return redirect()->route('offboarding.index')->with(
            'success',
            $offboardingTask->is_active
                ? 'Task offboarding berhasil diaktifkan.'
                : 'Task offboarding berhasil dinonaktifkan.'
        );
    }

    public function start(Request $request, Karyawanstaff $karyawanstaff): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_pengajuan' => ['required', 'date', 'before_or_equal:today'],
            'tanggal_kerja_terakhir' => ['required', 'date', 'after_or_equal:tanggal_pengajuan'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        return DB::transaction(function () use ($validated, $karyawanstaff): RedirectResponse {
            $staff = Karyawanstaff::query()->lockForUpdate()->findOrFail($karyawanstaff->id);

            if ($staff->status !== 'AKTIF') {
                return redirect()->back()
                    ->withErrors(['offboarding' => 'Offboarding hanya dapat dimulai untuk karyawan berstatus Aktif.'])
                    ->withInput();
            }

            $tasks = OffboardingTask::query()->where('is_active', true)->orderBy('id')->get(['id']);
            if ($tasks->isEmpty()) {
                return redirect()->back()
                    ->withErrors(['offboarding' => 'Aktifkan minimal satu task offboarding sebelum memulai proses.'])
                    ->withInput();
            }

            $staff->offboardingRecord()->create($validated);
            $staff->offboardingAssignments()->createMany(
                $tasks->map(fn (OffboardingTask $task) => [
                    'offboarding_task_id' => $task->id,
                    'status' => 'belum selesai',
                ])->all()
            );
            $staff->status = 'OFFBOARDING';
            $staff->save();

            return redirect()
                ->route('staff.show', $staff)
                ->with('success', 'Proses offboarding dimulai. Karyawan tetap bekerja sampai tanggal kerja terakhir.');
        });
    }

    public function assignToStaff(Request $request, Karyawanstaff $karyawanstaff): RedirectResponse
    {
        $validated = $request->validate([
            'offboarding_task_id' => [
                'required',
                'integer',
                Rule::exists('offboarding_tasks', 'id')->where('is_active', true),
                Rule::unique('offboarding_task_karyawan', 'offboarding_task_id')
                    ->where('karyawanstaff_id', $karyawanstaff->id),
            ],
        ]);

        if ($karyawanstaff->status !== 'OFFBOARDING') {
            return redirect()->back()->withErrors(['offboarding_task_id' => 'Task hanya dapat ditambahkan saat karyawan menjalani offboarding.']);
        }

        $karyawanstaff->offboardingAssignments()->create([
            'offboarding_task_id' => $validated['offboarding_task_id'],
            'status' => 'belum selesai',
        ]);

        return redirect()->route('staff.show', $karyawanstaff)->with('success', 'Task offboarding berhasil ditambahkan.');
    }

    public function updateStaffStatuses(Request $request, Karyawanstaff $karyawanstaff): RedirectResponse
    {
        $validated = $request->validate([
            'statuses' => ['required', 'array', 'min:1'],
            'statuses.*' => ['required', Rule::in(['belum selesai', 'selesai'])],
        ]);

        if ($karyawanstaff->status !== 'OFFBOARDING') {
            return redirect()->back()->withErrors(['statuses' => 'Checklist hanya dapat diperbarui saat karyawan menjalani offboarding.']);
        }

        $assignments = $karyawanstaff->offboardingAssignments()
            ->whereIn('id', array_keys($validated['statuses']))
            ->get()
            ->keyBy('id');

        if ($assignments->count() !== count($validated['statuses'])) {
            return redirect()->back()
                ->withErrors(['statuses' => 'Status task offboarding tidak valid.'])
                ->withInput();
        }

        DB::transaction(function () use ($assignments, $validated): void {
            foreach ($validated['statuses'] as $assignmentId => $status) {
                $assignments->get($assignmentId)->update(['status' => $status]);
            }
        });

        return redirect()->route('staff.show', $karyawanstaff)->with('success', 'Checklist offboarding berhasil disimpan.');
    }

    public function complete(Karyawanstaff $karyawanstaff): RedirectResponse
    {
        return DB::transaction(function () use ($karyawanstaff): RedirectResponse {
            $staff = Karyawanstaff::query()
                ->with('offboardingRecord')
                ->lockForUpdate()
                ->findOrFail($karyawanstaff->id);

            if ($staff->status !== 'OFFBOARDING' || ! $staff->offboardingRecord) {
                return redirect()->back()->withErrors(['offboarding' => 'Karyawan ini tidak sedang menjalani offboarding.']);
            }

            $assignments = $staff->offboardingAssignments()->lockForUpdate()->get();
            if ($assignments->isEmpty() || $assignments->contains(fn ($assignment) => $assignment->status !== 'selesai')) {
                return redirect()->back()
                    ->withErrors(['offboarding' => 'Selesaikan semua task offboarding sebelum menonaktifkan karyawan.']);
            }

            if ($staff->offboardingRecord->tanggal_kerja_terakhir->isFuture()) {
                return redirect()->back()
                    ->withErrors(['offboarding' => 'Status Tidak Aktif baru dapat ditetapkan pada atau setelah tanggal kerja terakhir.']);
            }

            $staff->status = 'TIDAK AKTIF';
            $staff->save();

            return redirect()
                ->route('staff.show', $staff)
                ->with('success', 'Offboarding selesai. Status karyawan sekarang Tidak Aktif.');
        });
    }
}
