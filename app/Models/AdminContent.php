<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminContent extends Model
{
    protected $fillable = ['type', 'title', 'description', 'data', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['data' => 'array', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }
}
