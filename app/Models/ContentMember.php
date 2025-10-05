<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentMember extends Model
{
    protected $guarded = [
        'id',
    ];

    public function content()
    {
        return $this->belongsTo(Content::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
