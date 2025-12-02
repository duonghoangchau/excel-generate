<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'qrcode',
        'name',
        'email',
        'type',
        'position',
        'company',
        'region',
        'phone',
        'address',
    ];
}