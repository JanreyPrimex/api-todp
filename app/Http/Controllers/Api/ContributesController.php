<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contribute;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContributesController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user(); // logged-in user

        $validated = $request->validate([
            'organization' => 'nullable|string|max:255',
            'request_type' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contribute = Contribute::create([
            'name' => $user->name,
            'email' => $user->email,
            'organization' => $validated['organization'] ?? null,
            'request_type' => $validated['request_type'],
            'message' => $validated['message'],
            'user_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Form submitted successfully',
            'data' => $contribute
        ], 201);
    }

    public function ranking(Request $request)
    {
        $limit = (int) $request->query('limit', 10);

        $rows = Contribute::select('user_id', DB::raw('COUNT(*) as total'))
            ->groupBy('user_id')
            ->orderByDesc('total')
            ->limit($limit)
            ->with('user:id,name,email')
            ->get();

        $result = $rows->map(function ($row) {
            return [
                'user' => $row->user ? [
                    'id' => $row->user->id,
                    'name' => $row->user->name,
                    'email' => $row->user->email,
                ] : null,
                'total' => (int) $row->total,
            ];
        });

        return response()->json($result);
    }
}
