<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Departamento extends BaseModel
{
    use SoftDeletes;

    protected $table = 'departamentos';

    protected $fillable = [
        'pais_id',
        'nombre',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function pais()
    {
        return $this->belongsTo(Pais::class, 'pais_id');
    }
}
