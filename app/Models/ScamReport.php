<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScamReport extends Model
{
    protected $guarded = [];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_user_id');
    }
    //
}
