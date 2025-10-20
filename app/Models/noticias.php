<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class noticias extends Model
{

protected $table = 'noticias';

 
    public $timestamps = false;
    protected $fillable = [
        'titulo',
        'conteudo',
        'autor',
        'categoria',
    ];

}
