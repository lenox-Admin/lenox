<?php

namespace App;

use App\Ad;
use Illuminate\Database\Eloquent\Model;

class SharedProperty extends Model
{
    protected $table = "shared_property";

    protected $fillable = [
        'ad_id',
        'user_id',
        'sent_copy',
        'to_email'
    ];

    /**
     * Get the user that owns the SharedProperty
     *
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Get the user that owns the SharedProperty
     *
     */
    public function ad()
    {
        return $this->belongsTo(Ad::class, 'ad_id', 'id');
    }
}
