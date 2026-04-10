<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpRequest extends Model
{
    protected $fillable = [
        'user_id', 'organization_id', 'title', 'description', 'category', 'urgency', 
        'status', 'location', 'family_size', 'monetary_goal', 'monetary_collected'
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function files()
    {
        return $this->hasMany(RequestFile::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}
