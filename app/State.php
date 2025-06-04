<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class State extends Model
{
    protected $guarded = [];

    public $timestamps = false;

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public static function getAllStates()
    {
        // return self::whereIn('id', \App\Constants::ACTIVE_STATES)->orderBy('state_name')->get();
        return self::whereIn('country_id', \App\Constants::ACTIVE_COUNTRIES)->orderBy('state_name')->get();
    }
}
