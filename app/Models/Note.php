<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'note_ct',
        'note_ex',
        'note_element',
        'user_id',
        'module_id',
        'professor_id',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function professeur()
{
    return $this->belongsTo(User::class, 'professor_id');
}

    public function module() {
        return $this->belongsTo(Module::class, 'module_id');
    }

}
