<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TpoHdr extends Model
{
    use HasFactory;

    protected $table = 'pohdr_tbl';
    protected $primaryKey = 'pono';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = true;
    protected $fillable = [
        'pono',
        'formc',
        'podat',
        'potype',
        'topay',
        'tdesc',
        'curco',
        'currency_rate',
        'freight_cost',
        'shvia',
        'sconp',
        'delco',
        'dconp',
        'delnm',
        'dtoa',
        'dphone',
        'dfax',
        'braco',
        'gramt',
        'diper',
        'diamt',
        'vatax',
        'txamt',
        'pph',
        'pphv',
        'stamp',
        'noteh',
        'prctr',
        'supno',
        'user_id',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

    protected static function booted()
    {
        static::deleting(function ($tpohdr) {
            $tpohdr->tpodtl()->delete();
        });
    }


    public function vendor()
    {
        return $this->belongsTo(Mvendor::class, 'supno', 'supno');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tpodtl()
    {
        return $this->hasMany(TpoDtl::class, 'pono', 'pono');
    }

    public function formcode()
    {
        return $this->belongsTo(Mformcode::class, 'formc', 'formc');
    }

    public function branches()
    {
        return $this->belongsTo(Mbranch::class, 'braco', 'braco');
    }

    public function currency()
    {
        return $this->belongsTo(Mcurco::class, 'curco', 'curco');
    }
}
