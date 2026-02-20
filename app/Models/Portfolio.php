<?php

namespace App\Models;
use App\Models\Service;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = ['service_id','thumbnail', 'link', 'desc'];
    
    public function service () {
        return $this->belongsTo(Service::class, 'service_id');
    }
}
