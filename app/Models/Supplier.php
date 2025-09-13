<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Supplier extends Model
{
     protected $fillable = ['name'];

    public function portfolio(): HasOne
    {
        return $this->hasOne(Portfolio::class);
    }
}
