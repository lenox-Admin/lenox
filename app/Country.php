<?php

namespace App;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    public function states(): HasMany
    {
        return $this->hasMany(State::class);
    }
}
