<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CalculationController extends Controller
{
    public function index()
    {
        $apiUrl = env('SAW_API_URL', 'http://127.0.0.1:8001') . '/api/saw/calculate';
        $results = null;
        $apiError = null;

        try {
            $response = Http::timeout(10)->get($apiUrl);

            if ($response->successful()) {
                $data = $response->json();
                if (!empty($data['has_data'])) {
                    $results = $data;
                } else {
                    $apiError = $data['message'] ?? 'Data perhitungan belum tersedia.';
                }
            } else {
                $apiError = 'Layanan FastAPI mengembalikan status HTTP ' . $response->status();
            }
        } catch (\Exception $e) {
            $apiError = 'Tidak dapat terhubung ke layanan FastAPI (pastikan Uvicorn berjalan di port 8001). Detail: ' . $e->getMessage();
        }

        return view('calculations.index', compact('results', 'apiError'));
    }
}