<?php

namespace App\Http\Controllers;

use App\Models\CandidateRegistration;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;


class CandidateRegistrationController extends Controller
{
    public function store(Request $request)
    {
        $validatedRequest = request()->validate([
            'name' => 'required',
            'gender' => 'required',
            'phone_number' => 'required',
            'email' => 'string|email|max:255|unique:users|nullable',
            'constituency' => 'string|max:255 ',
            'address' => 'string|max:255',
        ]);

        Log::info('Validated is ',['Validated  ' => $validatedRequest]);

        $candidateRegistration = new CandidateRegistration;
        $candidateRegistration->create($validatedRequest);

        return redirect('/dashboard');
    }

}
