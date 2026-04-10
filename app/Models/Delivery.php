<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = ['donation_id', 'pickup_date', 'status'];

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
