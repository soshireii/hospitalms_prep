<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'fname',
        'lname',
        'contact',
        'email',
    ];
}
