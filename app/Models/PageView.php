<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageView extends Model
{
    protected $fillable = [
        "session_id",
        "user_id",
        "url_path",
        "time_spend_seconds",
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
