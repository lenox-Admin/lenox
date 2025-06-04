<?php

namespace App;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];

    public function sub_categories(): HasMany
    {
        return $this->hasMany(\App\Sub_Category::class);
    }

    public function brands(): HasMany
    {
        return $this->hasMany(Brand::class);
    }
}
