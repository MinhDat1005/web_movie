<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    public $timestamps = false;
    use HasFactory;
    public function movies()
    {
        return $this->hasMany(Movie::class, 'country_id', 'id')->orderBy('id', 'DESC');
    }
}
