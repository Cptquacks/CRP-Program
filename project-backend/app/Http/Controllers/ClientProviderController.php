<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Provider;
use Illuminate\Http\Request;

class ClientProviderController extends Controller
{
    /*
     *  This methods update a existent relation
     */
    public function updateProvider(Request $request, Client $client) {

        $data = $request->validate([
            'providerID' => 'required|exists:providers,id',
            'startDate'  => 'date',
            'isActive'   => 'boolean',
        ]);

        if (!$client->providers()->where('provider_id', $data['providerID'])->exists()) {

            return response()->json([
                'message' => 'This relation was not found'
            ], 404);
        }

        $client->providers()->updateExistingPivot(
            $data['providerID'],
            [
                'startDate' => $data['startDate'] ?? now(),
                'isActive'  => $data['isActive']  ?? true,
            ]
        );

        return response()->json(['message' => 'Relation updated', 'data' => $client->load('providers')]);
    }

    /*
     * This methods create a new relation in the pivot table
     */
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
            ], 409);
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

    /*
     * This method deletes a existent relation in the pivot table
     */
    public function detachProvider(Client $client, Provider $provider) {
        if (!$client->providers()->where('provider_id', $provider->id)->exists()) {

            return response()->json([
                'message' => 'Relation not found'
            ], 404);
        }

        $client->providers()->detach($provider->id);
        return response()->json(['message' => 'Relation deleted', 'data' => $client->load('providers')]);
    }
}
