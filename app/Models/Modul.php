<?php

namespace App\Models;

use Database\Factories\ModulFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modul extends Model
{
    /** @use HasFactory<ModulFactory> */
    use HasFactory;

    protected $fillable = [
        'nama',
    ];
}
