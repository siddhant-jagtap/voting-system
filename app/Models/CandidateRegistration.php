<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateRegistration extends Model
{
    //
    protected $guarded = [];


    public function totalNumberOfCandidates(): int {
        return CandidateRegistration::get()->count();
    }

}
