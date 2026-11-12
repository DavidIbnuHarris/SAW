<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SawCalculator;

class CalculationController extends Controller
{
    public function index(SawCalculator $calculator)
    {
        // Mengeksekusi service perhitungan SAW secara dinamis
        // Fungsi ini mengembalikan array: providers, criteria, matrixX, matrixR, matrixV, results
        $data = $calculator->calculate();

        return view('calculations.index', $data);
    }
}