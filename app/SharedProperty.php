<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SharedProperty extends Model
{
    protected $table = 'shared_property';

    protected $fillable = [
        'ad_id',
        'user_id',
        'sent_copy',
        'to_email',
    ];

    /**
     * Get the user that owns the SharedProperty
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the user that owns the SharedProperty
     */
    public function ad(): BelongsTo
    {
        return $this->belongsTo(Ad::class, 'ad_id', 'id');
    }
}
