<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $guarded = [];
    public $timestamps = false;

    public function state(){
        return $this->belongsTo(State::class);
    }

    public static function getAllCities() {
        return self::whereIn('state_id', \App\Constants::ACTIVE_STATES)->orderBy('city_name')->get();
    }
}
