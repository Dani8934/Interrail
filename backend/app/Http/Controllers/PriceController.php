<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePriceRequest;
use App\Http\Requests\UpdatePriceRequest;
use App\Http\Resources\PriceResource;
use App\Models\Price;

class PriceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PriceResource::collection(Price::with('pass')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePriceRequest $request)
    {
        $price = PriceResource::create($request->validated());
        return new PriceResource($price->load('pass'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Price $price)
    {
        return new PriceResource($price->load('pass'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePriceRequest $request, Price $price)
    {
        $price->update($request->validated());
        return new PriceResource($price->load('pass'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Price $price)
    {
        if($price->delete()){
            return response()->noContent();
        }
        abort(500);
    }
}
