<?php

namespace App;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Sub_Category extends Model
{
    protected $table = 'categories';

    public function parentCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
