<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colmeia extends Model
{
    use HasFactory;

    protected $table = 'colmeias';

    protected $fillable = [
        'apicultor_id',
        'identificacao',
        'tipo',
        'quantidade',
        'localizacao',
    ];

    public function apicultor()
    {
        return $this->belongsTo(Apicultor::class);
    }
}
