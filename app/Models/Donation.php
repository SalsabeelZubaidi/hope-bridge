<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = ['donor_id', 'help_request_id', 'type', 'frequency', 'amount', 'status'];

    public function donor()
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function helpRequest()
    {
        return $this->belongsTo(HelpRequest::class);
    }

    public function inKindDonation()
    {
        return $this->hasOne(InKindDonation::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }
}
