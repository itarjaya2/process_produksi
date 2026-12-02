<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\LemburActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LemburActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'module' => ['nullable', 'in:staff,nonstaff'],
            'event' => ['nullable', 'in:created,updated,status'],
            'tanggal_dari' => ['nullable', 'date'],
            'tanggal_sampai' => ['nullable', 'date', 'after_or_equal:tanggal_dari'],
            'cari' => ['nullable', 'string', 'max:100'],
        ]);

        $user = $request->user();
        $isHrd = strtoupper(trim((string) $user?->departement)) === 'HRGA'
        || $user?->roles === 'manager';
        $query = LemburActivityLog::query()->with('user');

        // HRD melihat semua log; pengguna lain hanya melihat log departemennya.
        if (!$isHrd) {
            $department = strtoupper(trim((string) $user?->departement));
            if ($department === '') {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereRaw('UPPER(TRIM(department)) = ?', [$department]);
            }
        }

        if (!empty($filters['module'])) {
            $query->where('module', $filters['module']);
        }
        if (!empty($filters['event'])) {
            $query->where('event_type', $filters['event']);
        }
        if (!empty($filters['tanggal_dari'])) {
            $query->whereDate('created_at', '>=', $filters['tanggal_dari']);
        }
        if (!empty($filters['tanggal_sampai'])) {
            $query->whereDate('created_at', '<=', $filters['tanggal_sampai']);
        }
        if (!empty($filters['cari'])) {
            $search = $filters['cari'];
            $query->where(function ($logs) use ($search) {
                $logs->where('employee_name', 'like', '%'.$search.'%')
                    ->orWhere('department', 'like', '%'.$search.'%')
                    ->orWhere('header_id', 'like', '%'.$search.'%')
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$search.'%'));
            });
        }

        $logs = $query->latest('created_at')->paginate(20)->withQueryString();

        return view('role.hrd.lembur.activitylog.index', compact('logs', 'filters'));
    }
}
