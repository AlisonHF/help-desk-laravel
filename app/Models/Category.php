<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['description'])]
class Category extends Model
{
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
