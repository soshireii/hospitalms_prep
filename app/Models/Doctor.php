<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'fname',
        'lname',
        'contact',
        'email',
        'role',
    ];
}
