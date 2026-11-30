<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class orders extends Model
{
    protected $fillable = ['rest_id','karbars_id'];

    public function karbars()
    {
        return $this->belongsTo(karbars::class,'karbars_id');
    }

    public function rest()
    {
        return $this->belongsTo(rest::class,'rest_id');
    }
    use HasFactory;
}
