<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fruit;

class FruitController extends Controller
{
    /**
     * Display fruits page
     */
    public function index()
    {
        $fruits = Fruit::all();

        return view('fruit', compact('fruits'));
    }

    /**
     * Store new fruit
     */
    public function store(Request $request)
    {
        $request->validate([
            'fruit_name' => 'required',
            'category' => 'required',
            'price_per_kilogram' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'description' => 'nullable',
            'availability' => 'required'
        ]);

        Fruit::create([
            'fruit_name' => $request->fruit_name,
            'category' => $request->category,
            'price_per_kilogram' => $request->price_per_kilogram,
            'stock_quantity' => $request->stock_quantity,
            'description' => $request->description,
            'availability' => $request->availability
        ]);

        return redirect()->route('fruits.index')
            ->with('success', 'Fruit added successfully.');
    }

    /**
     * Update fruit
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'fruit_name' => 'required',
            'category' => 'required',
            'price_per_kilogram' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'description' => 'nullable',
            'availability' => 'required'
        ]);

        $fruit = Fruit::findOrFail($id);

        $fruit->update([
            'fruit_name' => $request->fruit_name,
            'category' => $request->category,
            'price_per_kilogram' => $request->price_per_kilogram,
            'stock_quantity' => $request->stock_quantity,
            'description' => $request->description,
            'availability' => $request->availability
        ]);

        return redirect()->route('fruits.index')
            ->with('success', 'Fruit updated successfully.');
    }

    /**
     * Delete fruit
     */
    public function destroy(string $id)
    {
        $fruit = Fruit::findOrFail($id);

        $fruit->delete();

        return redirect()->route('fruits.index')
            ->with('success', 'Fruit deleted successfully.');
    }
}