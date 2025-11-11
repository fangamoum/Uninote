<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    protected $table = 'professeurs';  // si ta table s'appelle 'professeurs'

    protected $fillable = [
        'name',
    ];

    public function modules()
    {
        return $this->hasMany(Module::class, 'professor_id');
    }
}
