<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'persona_id',
        'matricula',
        'created_by',
        'deleted_by',
        'updated_by',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
}
