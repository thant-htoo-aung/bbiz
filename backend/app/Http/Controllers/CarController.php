<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        return Car::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_number' => 'required|string|unique:cars',
            'model' => 'required|string',
            'type' => 'nullable|string',
            'color' => 'nullable|string',
            'status' => 'required|string',
        ]);

        return Car::create($validated);
    }

    public function show(Car $car)
    {
        return $car;
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'plate_number' => 'string|unique:cars,plate_number,'.$car->id,
            'model' => 'string',
            'type' => 'nullable|string',
            'color' => 'nullable|string',
            'status' => 'string',
        ]);

        $car->update($validated);

        return $car;
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return response()->noContent();
    }
}
