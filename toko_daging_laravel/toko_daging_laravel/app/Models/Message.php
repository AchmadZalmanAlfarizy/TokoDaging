<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'message';

    public $timestamps = false;

    protected $fillable = [
        'user_id',   // kalau ada
        'name',
        'email',
        'number',
        'message',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
