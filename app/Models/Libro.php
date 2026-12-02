<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Libro extends Model
{
    protected $table = 'libro';

    protected $fillable = [
        'autor_id',
        'titulo',
        'isbn',
        'anio_publicacion',
        'paginas',
        'sinopsis',
    ];

    public function autor(): BelongsTo
    {
        return $this->belongsTo(Autor::class, 'autor_id');
    }
}
