<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Endereco extends Model
{
    use HasFactory;

    protected $table = 'enderecos';

    protected $fillable = [
        'apicultor_id',
        'logradouro',
        'bairro',
        'cidade',
        'uf',
        'cep',
    ];

    public function apicultor()
    {
        return $this->belongsTo(Apicultor::class);
    }
}
