<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Provider::with('clients')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string',
            'email' => 'required|email|unique:providers',
            'phone' => 'required|string',
            'area'  => 'required|string',
        ]);

        $provider = Provider::create($data);
        return response()->json($provider, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $provider = Provider::with('clients')->findOrFail($id);
        return response()->json($provider);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $provider = Provider::findOrFail($id);
        $data   = $request->validate([
            'name'  => 'required|string',
            'email' => 'required|unique:providers,email,' . $provider->id,
            'phone' => 'required|integer',
        ]);

        $provider->update($data);
        return response()->json($provider);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $provider = Provider::findOrFail($id);
        $provider->delete();
        return response()->json(['message' => 'Provider deleted']);

    }
}
