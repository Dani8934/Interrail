<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePassRequest;
use App\Http\Requests\UpdatePassRequest;
use App\Http\Resources\PassResource;
use App\Models\Pass;

class PassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PassResource::collection(Pass::with('destination', 'prices')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePassRequest $request)
    {
        $pass = PassResource::create($request->validated());
        return new PassResource($pass->load('destination', 'prices'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Pass $pass)
    {
        return new PassResource($pass->load('destination', 'prices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePassRequest $request, Pass $pass)
    {
        $pass->update($request->validated());
        return new PassResource($pass->load('destination', 'prices'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pass $pass)
    {
        if($pass->delete()){
            return response()->noContent();
        }
        abort(500);
    }
}
