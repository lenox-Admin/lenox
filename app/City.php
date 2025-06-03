<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $guarded = [];

    public $timestamps = false;

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public static function getAllCities()
    {
        return self::whereHas('state', function ($query) {
            return $query->whereIn('country_id', \App\Constants::ACTIVE_COUNTRIES);
        })->orderBy('city_name')->get();
    }
}
