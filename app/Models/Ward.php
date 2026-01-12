<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'state','district','city','ward_no','ward_name','lat','lng'
    ];
}
