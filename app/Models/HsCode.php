<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HsCode extends Model
{
    protected $table = 'mhsno_tbl';
    protected $primaryKey = 'hsn';
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'hsn',
        'bm',
        'bmt',
        'ppnbm',
        'descr'
    ];
}
