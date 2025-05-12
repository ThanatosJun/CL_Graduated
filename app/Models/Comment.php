<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['nickname', 'content'];
    // A commment belongs to a user
    public function commentor()
    {
        return $this->belongsTo(User::class, 'commentor_id');
    }
}
