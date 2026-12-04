<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Ticket::with(['category', 'department', 'creator', 'assignee'])
            ->status($request->status)
            ->priority($request->priority)
            ->when($request->category_id, fn ($q, $v) => $q->where('category_id', $v))
            ->when($request->assigned_to, fn ($q, $v) => $q->where('assigned_to', $v))
            ->when($request->search, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('subject', 'like', "%{$s}%")
                    ->orWhere('ticket_number', 'like', "%{$s}%");
            }));

        // Employees only ever see their own tickets.
        if ($user->role === 'employee') {
            $query->where('created_by', $user->id);
        }

        $tickets = $query->orderByDesc('created_at')->paginate($request->integer('per_page', 15));

        return response()->json($tickets);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['nullable', 'exists:ticket_categories,id'],
            'priority' => ['nullable', Rule::in(['low', 'medium', 'high', 'urgent'])],
        ]);

        $user = $request->user();

        $ticket = DB::transaction(function () use ($data, $user) {
            $data['ticket_number'] = 'TCK-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
            $data['created_by'] = $user->id;
            $data['department_id'] = $user->department_id;
            $data['status'] = 'open';

            return Ticket::create($data);
        });

        return response()->json($ticket->load(['category', 'department', 'creator']), 201);
    }

    public function show(Request $request, Ticket $ticket)
    {
        $this->authorizeView($request, $ticket);

        return response()->json($ticket->load(['category', 'department', 'creator', 'assignee', 'comments.user', 'assets']));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $user = $request->user();

        if ($user->role === 'employee') {
            abort(403, 'Employees cannot modify ticket routing or status.');
        }

        $data = $request->validate([
            'subject' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'category_id' => ['nullable', 'exists:ticket_categories,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'priority' => ['sometimes', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'status' => ['sometimes', Rule::in(['open', 'in_progress', 'on_hold', 'resolved', 'closed'])],
            'due_at' => ['nullable', 'date'],
        ]);

        if (($data['status'] ?? null) === 'resolved' && $ticket->status !== 'resolved') {
            $data['resolved_at'] = now();
        }

        $ticket->update($data);

        return response()->json($ticket->load(['category', 'department', 'creator', 'assignee']));
    }

    public function destroy(Request $request, Ticket $ticket)
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        $ticket->delete();

        return response()->json(['message' => 'Ticket deleted.']);
    }

    protected function authorizeView(Request $request, Ticket $ticket): void
    {
        $user = $request->user();

        if ($user->role === 'employee' && $ticket->created_by !== $user->id) {
            abort(403, 'You may only view your own tickets.');
        }
    }
}
