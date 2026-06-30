<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RajaOngkirController extends Controller
{
    private string $apiKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('rajaongkir.api_key');
        $this->baseUrl = rtrim(config('rajaongkir.base_url'), '/');
    }

    public function search(Request $request)
    {
        $query = $request->query('q', '');

        if (strlen($query) < 3) {
            return response()->json(['data' => []]);
        }

        $response = Http::withHeaders(['key' => $this->apiKey])
            ->get("{$this->baseUrl}/destination/domestic-destination", [
                'search' => $query,
                'limit' => 15,
                'offset' => 0,
            ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Gagal mengambil data lokasi.'], 502);
        }

        return response()->json($response->json());
    }

    public function cost(Request $request)
    {
        $request->validate([
            'destination' => 'required|integer',
            'courier' => 'required|in:jne,jnt,tiki,pos',
        ]);

        $weight = (int) config('rajaongkir.default_weight');
        $origin = config('rajaongkir.origin_city_id');

        $response = Http::withHeaders([
            'key' => $this->apiKey,
            'content-type' => 'application/x-www-form-urlencoded',
        ])->asForm()->post("{$this->baseUrl}/calculate/domestic-cost", [
            'origin' => $origin,
            'destination' => $request->destination,
            'weight' => $weight,
            'courier' => $request->courier,
        ]);

        if ($response->failed()) {
            return response()->json([
                'error' => 'Gagal mengambil tarif ongkir.',
            ], 502);
        }

        return response()->json($response->json());
    }
}
