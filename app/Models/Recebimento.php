<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recebimento extends Model
{
    use HasFactory;

    protected $fillable = [
        'venda_id',
        'data_recebimento',
        'valor_recebido',
    ];

    protected $casts = [
        'data_recebimento' => 'datetime',
    ];

    public function venda()
    {
        return $this->belongsTo(Venda::class);
    }
}
