<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Repository extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'visibility',
        'stars_count',
        'issues_count',
    ];

    protected $casts = [
        'stars_count' => 'integer',
        'issues_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function snippets()
    {
        return $this->hasMany(Snippet::class);
    }

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }

    public function stars()
    {
        return $this->hasMany(Star::class);
    }

}
