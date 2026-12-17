<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Throwable;

class WilayahController extends Controller
{
    private const BASE_URL = 'https://emsifa.github.io/api-wilayah-indonesia/api';

    /**
     * @return array<int, array{id: string, name: string}>
     */
    public static function fetchProvinces(): array
    {
        try {
            $response = Http::timeout(5)->get(self::BASE_URL.'/provinces.json');

            return $response->successful() && is_array($response->json())
                ? $response->json()
                : [];
        } catch (Throwable) {
            return [];
        }
    }

    public function cities(string $provinceId): JsonResponse
    {
        if (! ctype_digit($provinceId)) {
            return response()->json([]);
        }

        try {
            $response = Http::timeout(5)->get(self::BASE_URL."/regencies/{$provinceId}.json");

            return response()->json(
                $response->successful() && is_array($response->json()) ? $response->json() : []
            );
        } catch (Throwable) {
            return response()->json([]);
        }
    }
}
