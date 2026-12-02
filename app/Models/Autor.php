<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Autor extends Model
{
    protected $table = 'autor';

    protected $fillable = [
        'nombre',
        'apellidos',
        'nacionalidad',
        'fecha_nacimiento',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
        ];
    }

    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class, 'autor_id');
    }
}
