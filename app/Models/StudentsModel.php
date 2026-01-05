<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentsModel extends Model
{
    use HasFactory;

    /**
     * Explicit table name because model class name doesn't follow singular convention.
     */
    protected $table = 'students';

    /**
     * Mass assignable attributes for students.
     */
    protected $fillable = [
        'prenom',
        'nom',
        'email',
        'date_de_naissance',
        'cours_id',
    ];
}
