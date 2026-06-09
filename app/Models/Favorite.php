<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Ad;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Favorite extends Model
{

use HasFactory;
    protected $fillable = [
    'user_id',
    'ad_id'
];

public function ad()
{
    return $this->belongsTo(Ad::class);
}
}
