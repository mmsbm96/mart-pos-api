<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cashier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CashierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $cashiers = Cashier::with('user')->get();
        return response()->json($cashiers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'employee_id' => 'required|string|unique:cashiers',
            'phone' => 'nullable|string|max:20',
            'status' => 'sometimes|in:active,inactive',
        ]);

        $cashier = Cashier::create($validated);
        $cashier->load('user');
        return response()->json($cashier, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cashier $cashier): JsonResponse
    {
        $cashier->load('user');
        return response()->json($cashier);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cashier $cashier): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'sometimes|in:active,inactive',
        ]);

        $cashier->update($validated);
        $cashier->load('user');
        return response()->json($cashier);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cashier $cashier): JsonResponse
    {
        $cashier->delete();
        return response()->json(null, 204);
    }
}
