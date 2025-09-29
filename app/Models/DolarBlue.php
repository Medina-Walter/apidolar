<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DolarBlue extends Model
{
    protected $table = 'dolar_blue';
    protected $fillable = ['fecha', 'compra', 'venta'];
}

