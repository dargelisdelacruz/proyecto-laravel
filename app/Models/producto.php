<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class producto extends Model
{
    protected $table = 'productos';

    protected $guarded =[];

      public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }
    //

}
