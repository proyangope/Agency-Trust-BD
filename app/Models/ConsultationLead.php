<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsultationLead extends Model
{
    protected $guarded = [];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }
    //
}
