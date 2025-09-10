<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $table = 'users'; // make sure this matches your table name

    protected $primaryKey = 'email'; // use email as primary key
    public $incrementing = false;    // email is not auto-increment
    protected $keyType = 'string';   // email is a string

    protected $fillable = [
        'email',
        'password',
        'key',
        // add other columns you want to mass assign
    ];
       public $timestamps = false;
}
