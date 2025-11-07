<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Produto extends Model
{
    use HasFactory;

    protected $table = 'produtos';

    protected $fillable = [
        'apicultor_id',
        'nome',
        'descricao',
        'preco',
        'imagem',
    ];

    public function apicultor()
    {
        return $this->belongsTo(Apicultor::class);
    }

    public function deleteImagem()
    {
        if ($this->imagem) {
            Storage::disk('public')->delete($this->imagem);
        }
    }
}
