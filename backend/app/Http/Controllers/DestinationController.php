<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDestinationRequest;
use App\Http\Requests\UpdateDestinationRequest;
use App\Http\Resources\DestinationResource;
use App\Models\Destination;

class DestinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return DestinationResource::collection(Destination::with('passes')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDestinationRequest $request)
    {
        $destination = Destination::create($request->validated());
        return new DestinationResource($destination->load('passes'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Destination $destination)
    {
        return new DestinationResource($destination->load('passes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDestinationRequest $request, Destination $destination)
    {
        $destination->update($request->validated());
        return new DestinationResource($destination->load('passes'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Destination $destination)
    {
        if($destination->delete()){
            return response()->noContent();
        }
        abort(500);
    }
}
