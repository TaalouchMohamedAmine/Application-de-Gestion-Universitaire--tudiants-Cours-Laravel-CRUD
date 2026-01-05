<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class coursModel extends Model
{
    use HasFactory;

    /**
     * Table name
     */
    protected $table = 'cours';

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'nom_de_cours',
        'code_de_cours',
        'nombre_de_credits',
    ];
}
