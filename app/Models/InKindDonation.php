<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InKindDonation extends Model
{
    protected $fillable = ['donation_id', 'description', 'image', 'condition'];

    public function donation()
    {
        return $this->belongsTo(Donation::class);
    }
}
