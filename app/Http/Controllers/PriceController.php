<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePriceRequest;
use App\Http\Requests\UpdatePriceRequest;
use App\Models\Price;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function index()
    {
        $price=Price::all();
        return view('dashboard.price', compact('price'));
    }

    public function landing()
    {
        $price = Price::all();
        return view('pages.price', compact('price'));
    }

    public function store(StorePriceRequest $request)
    {
        $data = $request->validated();
        $price = Price::create($data);

        return response()->json([
            'success' => 'Price created successfully',
            'price' => $price
        ]);
    }

    public function update(UpdatePriceRequest $request, string $id)
    {
        $data = $request->validated();
        $price = Price::findOrFail($id);
        $price->update($data);

        return response()->json([
            'success' => 'Price updated successfully',
            'price' => $price
        ]);
    }

    public function destroy(string $id)
    {
        $price = Price::findOrFail($id);
        $price->delete();

        return response()->json([
            'success' => 'Price deleted successfully'
        ]);
    }

    public function choose(Request $request, string $id)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $price = Price::findOrFail($id);
        $user->price()->associate($price);
        $user->save();

        return response()->json([
            'message' => 'Plan selected successfully.',
            'price' => $price
        ]);
    }
}
