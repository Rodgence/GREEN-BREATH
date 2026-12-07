<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuditLogController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', AuditLog::class);

        $query = AuditLog::query()->with('user');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(fn ($q) => $q->where('description', 'like', "%{$search}%")
                ->orWhere('auditable_type', 'like', "%{$search}%")
                ->orWhere('action', 'like', "%{$search}%"));
        }

        foreach (['action', 'auditable_type'] as $filter) {
            if (filled($request->query($filter))) {
                $query->where($filter, $request->query($filter));
            }
        }

        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $records = $query->latest()->paginate(30)->withQueryString()->through(fn ($log) => [
            'id' => $log->id,
            'user' => $log->user?->name ?? 'System',
            'action' => $log->action,
            'description' => $log->description,
            'auditable' => $log->auditable_type ? class_basename($log->auditable_type).' #'.$log->auditable_id : null,
            'ip_address' => $log->ip_address,
            'created_at' => $log->created_at?->format('d M Y H:i:s'),
            'changes' => [
                'old' => $log->old_values,
                'new' => $log->new_values,
            ],
        ]);

        return Inertia::render('admin/audit/index', [
            'records' => $records,
            'filters' => $request->only(['q', 'action', 'auditable_type', 'from', 'to']),
            'actions' => AuditLog::query()->distinct()->orderBy('action')->pluck('action'),
            'types' => AuditLog::query()->whereNotNull('auditable_type')->distinct()->orderBy('auditable_type')->pluck('auditable_type')
                ->map(fn ($type) => ['value' => $type, 'label' => class_basename($type)]),
        ]);
    }
}
