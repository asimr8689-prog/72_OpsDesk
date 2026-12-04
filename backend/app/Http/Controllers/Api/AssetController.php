<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $assets = Asset::with(['department', 'currentAssignment.user'])
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->type, fn ($q, $v) => $q->where('type', $v))
            ->when($request->department_id, fn ($q, $v) => $q->where('department_id', $v))
            ->when($request->search, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('asset_tag', 'like', "%{$s}%")
                    ->orWhere('serial_number', 'like', "%{$s}%");
            }))
            ->orderBy('name')
            ->paginate($request->integer('per_page', 15));

        return response()->json($assets);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'asset_tag' => ['required', 'string', 'max:255', 'unique:assets,asset_tag'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['hardware', 'software'])],
            'category' => ['nullable', 'string', 'max:255'],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric'],
            'warranty_expires_at' => ['nullable', 'date'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['status'] = 'available';
        $asset = Asset::create($data);

        return response()->json($asset->load('department'), 201);
    }

    public function show(Asset $asset)
    {
        return response()->json($asset->load(['department', 'assignments.user', 'assignments.assignedBy', 'tickets']));
    }

    public function update(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'manufacturer' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'purchase_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric'],
            'warranty_expires_at' => ['nullable', 'date'],
            'status' => ['sometimes', Rule::in(['available', 'assigned', 'maintenance', 'retired'])],
            'department_id' => ['nullable', 'exists:departments,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $asset->update($data);

        return response()->json($asset->load('department'));
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return response()->json(['message' => 'Asset deleted.']);
    }

    public function assign(Request $request, Asset $asset)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($asset->status === 'assigned') {
            abort(422, 'Asset is already assigned. Return it before reassigning.');
        }

        $assignment = DB::transaction(function () use ($asset, $data, $request) {
            $assignment = $asset->assignments()->create([
                'user_id' => $data['user_id'],
                'assigned_by' => $request->user()->id,
                'assigned_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            $asset->update(['status' => 'assigned']);

            return $assignment;
        });

        return response()->json($assignment->load('user'), 201);
    }

    public function unassign(Request $request, Asset $asset)
    {
        $assignment = $asset->currentAssignment()->first();

        if (! $assignment) {
            abort(422, 'Asset is not currently assigned.');
        }

        DB::transaction(function () use ($asset, $assignment) {
            $assignment->update(['returned_at' => now()]);
            $asset->update(['status' => 'available']);
        });

        return response()->json(['message' => 'Asset returned.']);
    }

    public function linkTicket(Request $request, Asset $asset)
    {
        $data = $request->validate(['ticket_id' => ['required', 'exists:tickets,id']]);
        $asset->tickets()->syncWithoutDetaching([$data['ticket_id']]);

        return response()->json(['message' => 'Asset linked to ticket.']);
    }
}
