<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Ticket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $ticketBase = Ticket::query();
        if ($user->role === 'employee') {
            $ticketBase->where('created_by', $user->id);
        }

        $ticketsByStatus = (clone $ticketBase)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ticketsByPriority = (clone $ticketBase)
            ->selectRaw('priority, count(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        $data = [
            'tickets' => [
                'total' => (clone $ticketBase)->count(),
                'by_status' => $ticketsByStatus,
                'by_priority' => $ticketsByPriority,
                'unassigned' => $user->role === 'employee' ? null : (clone $ticketBase)->whereNull('assigned_to')->whereNotIn('status', ['resolved', 'closed'])->count(),
                'overdue' => (clone $ticketBase)->whereNotNull('due_at')->where('due_at', '<', now())->whereNotIn('status', ['resolved', 'closed'])->count(),
            ],
            'recent_tickets' => (clone $ticketBase)->with(['category', 'assignee'])->latest()->limit(5)->get(),
        ];

        if ($user->role !== 'employee') {
            $data['assets'] = [
                'total' => Asset::count(),
                'by_status' => Asset::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
                'by_type' => Asset::selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type'),
                'under_warranty' => Asset::whereNotNull('warranty_expires_at')->where('warranty_expires_at', '>=', now())->count(),
            ];
        }

        return response()->json($data);
    }
}
