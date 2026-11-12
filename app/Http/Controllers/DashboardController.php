<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Criterion;
use App\Models\Respondent;
use App\Models\CalculationResult;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProviders = Provider::count();
        $totalCriteria = Criterion::count();
        $totalRespondents = Respondent::count();
        
        // Ambil provider dengan rank 1 (terbaik) dari hasil perhitungan terakhir
        $bestProvider = CalculationResult::with('provider')->where('rank', 1)->first();

        return view('dashboard', compact(
            'totalProviders', 
            'totalCriteria', 
            'totalRespondents', 
            'bestProvider'
        ));
    }
}