<?php

namespace App\Models;

use App\Models\AnnouncedPuResult;
use Illuminate\Database\Eloquent\Model;

class PollingUnit extends Model
{
    //
    protected $table = 'polling_unit';

    protected $primaryKey = 'uniqueid';

    public $timestamps = false;

    protected $guarded = [];

    public function results()
    {
        return $this->hasMany(AnnouncedPuResult::class, 
            'polling_unit_uniqueid', 'uniqueid'
            );
    }
}
