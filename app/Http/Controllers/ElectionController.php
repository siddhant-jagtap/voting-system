<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Support\Facades\Log;

class ElectionController extends Controller
{
    public function store()
    {

        Log::info('request ', ['request' => request()->all()]);

        $validated = request()->validate([
            'name' => 'required, string',
            'constituency_name' => 'required, string',
            'starts_at' => 'required',
            'ends_at' => 'required',
        ]);

        Log::info('request ', ['request' => json_encode($validated)]);

        $election = Election::create($validated);
        return redirect('/');
    }
}
