<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Animal extends Model
{
    protected $table = 'animales';

    protected $primaryKey = 'id_animal';

    public $timestamps = false;

    protected $fillable = [
        'identificacion',
        'especie',
        'raza',
        'sexo'
    ];
}
