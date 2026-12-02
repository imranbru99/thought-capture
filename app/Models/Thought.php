<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Thought extends Model
{
    protected $table = 'thoughts';

    protected $fillable = ['thought', 'kind', 'kept', 'release'];

    protected $casts = ['kept' => 'boolean'];
}
