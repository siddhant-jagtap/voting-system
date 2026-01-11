<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateRegistration extends Model
{
    //
    protected $guarded = [];

    public function elections(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

}
