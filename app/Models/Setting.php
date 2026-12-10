<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const STORE_NAME_MAX_LENGTH = 255;

    protected $fillable = [
        'store_name',
    ];
}
