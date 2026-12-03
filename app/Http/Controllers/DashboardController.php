<?php

namespace App\Http\Controllers;

use App\Models\Criterion;
use App\Models\Provider;
use App\Models\Respondent;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRespondents = Respondent::count();
        $webRespondents = Respondent::where('source', 'web')->count();
        $formRespondents = Respondent::where('source', 'google_form')->count();
        $totalProviders = Provider::count();
        $totalCriteria = Criterion::count();

        return view('dashboard', compact(
            'totalRespondents',
            'webRespondents',
            'formRespondents',
            'totalProviders',
            'totalCriteria'
        ));
    }
}