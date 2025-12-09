<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use SoftDeletes;

    protected $fillable = ['title', 'target', 'major', 'description', 'poster', 'actived'];
    
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}
