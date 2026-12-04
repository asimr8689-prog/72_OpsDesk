<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TicketCategory;
use Illuminate\Http\Request;

class TicketCategoryController extends Controller
{
    public function index()
    {
        return response()->json(TicketCategory::withCount('tickets')->orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:ticket_categories,name'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:7'],
        ]);

        return response()->json(TicketCategory::create($data), 201);
    }

    public function update(Request $request, TicketCategory $ticketCategory)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255', 'unique:ticket_categories,name,'.$ticketCategory->id],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:7'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $ticketCategory->update($data);

        return response()->json($ticketCategory);
    }

    public function destroy(TicketCategory $ticketCategory)
    {
        $ticketCategory->delete();

        return response()->json(['message' => 'Category deleted.']);
    }
}
