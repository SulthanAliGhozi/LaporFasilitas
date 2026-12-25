<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'sla_hours',
        'default_priority',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
