<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KavannahAim extends Model
{
    protected $table = 'kavannah_aims';

    protected $fillable = ['aim_name', 'review_on', 'proof', 'chavruta', 'seen', 'weeks', 'review'];

    protected $casts = ['review_on' => 'date', 'seen' => 'boolean'];
}
