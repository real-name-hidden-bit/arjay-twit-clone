<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tweet extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'content']; // Allow mass assignment

    // A tweet belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A tweet can have many likes
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}