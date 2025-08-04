<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'data_venda',
        'valor_total',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function recebimentos()
    {
        return $this->hasMany(Recebimento::class);
    }

    public function isRecebida()
    {
        return $this->recebimentos->sum('valor_recebido') >= $this->valor_total;
    }
}
