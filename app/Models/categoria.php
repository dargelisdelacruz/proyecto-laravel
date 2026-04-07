<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categoria extends Model
{
    protected $table = 'categoria';

    protected $guarded =[];

       public function productos()
    {
        return $this->hasMany(Producto::class, 'id_categoria');
    }
    //
}
