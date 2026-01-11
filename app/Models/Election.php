<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Election extends Model
{
    use HasFactory;
    protected $guarded;
    protected $casts = [
        self::STARTS_AT => 'datetime',
        self::ENDS_AT => 'datetime',
    ];
    public const ID = 'id';
    public const NAME = 'name';
    public const CONSTITUENCY_NAME = 'constituency_name';
    public const STARTS_AT = 'starts_at';
    public const ENDS_AT = 'ends_at';
    public const RESULT = 'result';

   protected $fillable = [
       self::ID,
       self::NAME,
       self::CONSTITUENCY_NAME,
       self::STARTS_AT,
       self::ENDS_AT,
       self::RESULT
   ];

//    public function candidates(): HasMany
//    {
//        return $this->hasMany(CandidateRegistration::class);
//    }


}
