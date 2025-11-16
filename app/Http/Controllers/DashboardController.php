<?php

namespace App\Http\Controllers;

use App\Models\CandidateRegistration;

class DashboardController extends Controller
{
    public function index()
    {
        $totalNumberOfRegisteredCandidates = CandidateRegistration::get()->count();

        return view('dashboard', compact('totalNumberOfRegisteredCandidates'));
    }
}
