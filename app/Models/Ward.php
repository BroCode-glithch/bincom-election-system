<?php

namespace App\Models;

use App\Models\PollingUnit;
use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    //
    protected $table = 'ward';

    protected $primaryKey = 'uniqueid';

    public $timestamps = false;

    protected $guarded = [];

    public function pollingUnits()
    {
        return $this->hasMany(PollingUnit::class, 'ward_id', 'ward_id');
    }
}
