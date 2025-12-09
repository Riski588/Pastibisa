<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
    
class Donation extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'campaign_id', 'donor_name', 'donor_email', 'amount', 'message','is_anonymous'];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}
