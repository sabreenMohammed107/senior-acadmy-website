<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PastTrainer extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
