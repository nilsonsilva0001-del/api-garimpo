<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Garimpo extends Model
{
    use HasFactory;
    
    protected $fillable = ['nome', 'localizacao', 'descricao', 'foto'];
}