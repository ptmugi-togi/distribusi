<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mvendor extends Model
{
    protected $table = 'mvendor_tbl';
    protected $primaryKey = 'supno';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'supno',
        'formc',
        'title',
        'prpos',
        'supna',
        'vgrp',
        'taxrn',
        'taxas',
        'address',
        'city',
        'phone',
        'fax',
        'post',
        'contact',
        'topay',
        'dopen',
        'alpse',
        'curco',
        'braco',
        'email',
    ];
}
