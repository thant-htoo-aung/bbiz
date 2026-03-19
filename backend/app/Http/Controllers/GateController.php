<?php

namespace App\Http\Controllers;

use App\Models\Gate;
use Illuminate\Http\Request;

class GateController extends Controller
{
    public function index()
    {
        return Gate::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'location' => 'nullable|string',
            'status' => 'required|string',
        ]);

        return Gate::create($validated);
    }

    public function show(Gate $gate)
    {
        return $gate;
    }

    public function update(Request $request, Gate $gate)
    {
        $validated = $request->validate([
            'name' => 'string',
            'location' => 'nullable|string',
            'status' => 'string',
        ]);

        $gate->update($validated);

        return $gate;
    }

    public function destroy(Gate $gate)
    {
        $gate->delete();

        return response()->noContent();
    }
}
