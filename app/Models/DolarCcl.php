<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DolarCcl extends Model
{
    protected $table = 'dolar_ccl';
    protected $fillable = ['fecha', 'compra', 'venta'];
}
