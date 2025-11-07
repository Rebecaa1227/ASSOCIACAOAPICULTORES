<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Apicultor extends Model
{
    use HasFactory;

    protected $table = 'apicultores';

    protected $fillable = ['nome', 'cpf', 'telefone', 'foto'];

        protected static function boot()
        {
            parent::boot();

            // Configurar delete cascade para todas as relações
            static::deleting(function($apicultor) {
                $apicultor->endereco()->delete();
                $apicultor->colmeias()->delete();
                $apicultor->produtos()->delete();
            });
        }

    public function endereco()
    {
        return $this->hasOne(Endereco::class);
    }

    public function colmeias()
    {
        return $this->hasMany(Colmeia::class);
    }

    public function produtos()
    {
        return $this->hasMany(Produto::class);
    }

    public function deleteFoto()
    {
        if ($this->foto) {
            Storage::disk('public')->delete($this->foto);
        }
    }
}
