<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Provider;
use Illuminate\Http\Request;

use function Symfony\Component\Clock\now;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Client::with('providers')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string',
            'email' => 'required|email|unique:clients',
            'phone' => 'required|integer',
        ]);

        $client = Client::create($data);
        return response()->json($client, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $client = Client::with('providers')->findOrFail($id);
        return response()->json($client);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $client = Client::findOrFail($id);
        $data   = $request->validate([
            'name'  => 'required|string',
            'email' => 'required|unique:clients,email,' . $client->id,
            'phone' => 'required|string',
        ]);

        $client->update($data);
        return response()->json($client);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $client = Client::findOrFail($id);
        $client->delete();
        return response()->json(['message' => 'Client deleted']);

    }

    public function attachProvider(Request $request, Client $client)
    {
        $data = $request->validate([
            'providerID' => 'required|exists:providers,id',
            'startDate'  => 'date',
            'isActive'   => 'boolean',
        ]);

        if ($client->providers()->where('provider_id', $data['providerID'])->exists()) {

            return response()->json([
                'message' => 'This relation alredy exists'
            ], 422);
        }

        $client->providers()->attach(
            $data['providerID'],
            [
                'startDate' => $data['startDate'] ?? now(),
                'isActive'  => $data['isActive']  ?? true,
            ]
        );

        return response()->json($client->load('providers'));
    }

    public function detachProvider(Client $client, Provider $provider) {
        if (!$client->providers()->where('provider_id', $provider->id)->exists()) {

            return response()->json([
                'message' => 'Relation not found'
            ], 404);
        }

        $client->providers()->detach($provider->id);
        return response()->json(['message' => 'Relation deleted']);
    }
}

