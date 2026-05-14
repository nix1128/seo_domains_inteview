<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Content;

class Domain extends Model
{
    protected $table = 'domains';

    protected $fillable = [
        'domain',
    ];

    public function contents(): HasMany
    {
        return $this->hasMany(Content::class);
    }
}
