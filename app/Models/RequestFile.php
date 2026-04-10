<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RequestFile extends Model
{
    protected $fillable = ['help_request_id', 'file_path'];

    public function helpRequest()
    {
        return $this->belongsTo(HelpRequest::class);
    }
}
