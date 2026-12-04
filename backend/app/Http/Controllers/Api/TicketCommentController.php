<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketCommentController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $user = $request->user();

        if ($user->role === 'employee' && $ticket->created_by !== $user->id) {
            abort(403, 'You may only comment on your own tickets.');
        }

        $data = $request->validate([
            'body' => ['required', 'string'],
            'is_internal' => ['sometimes', 'boolean'],
        ]);

        // Employees can never post internal (staff-only) notes.
        $data['is_internal'] = $user->role === 'employee' ? false : (bool) ($data['is_internal'] ?? false);
        $data['user_id'] = $user->id;

        $comment = $ticket->comments()->create($data);

        return response()->json($comment->load('user'), 201);
    }
}
