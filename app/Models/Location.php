<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name','ward_no','lat','lng'
    ];
}



// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Location extends Model
// {
//     protected $fillable = ['name','lat','lng'];
//     public $timestamps = false;
// }
