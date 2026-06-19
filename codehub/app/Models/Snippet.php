<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Snippet extends Model
{
    protected $fillable = [
        'repository_id',
        'title',
        'code',
        'language'
    ];

    public function repository()
    {
        return $this->belongsTo(Repository::class);
    }

}
