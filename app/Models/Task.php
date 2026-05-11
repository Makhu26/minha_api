<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Task extends Model
{
    //
    use HasFactory;
// Campos que podem ser preenchidos em massa:
    protected $table = 'tasks';
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'status',
    ];
    protected $casts = [
        'status' => 'string',
    ];
// Constantes de status (evita strings soltas no código):
    const STATUS_PENTENTE = 'pendente';
    const STATUS_PROGRESSO = 'em progresso';
    const STATUS_COMPLETO = 'concluido';
// Relação: uma Task pertence a um User

    public function user(){
        return $this->belongsTo(User::class);
    }
}
