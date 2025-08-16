<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $casts = [
        "jsonValue" => 'array'
    ];

    protected $fillable = [
        "region",
        "code",
        "jsonValue",
        "value",
        "isValue",
        "sort",
    ];
}
