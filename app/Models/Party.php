<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $table = 'party';

    protected $primaryKey = 'partyid';

    public $timestamps = false;

    public function results()
    {
        return $this->hasMany(AnnouncedPuResult::class, 'party_abbreviation', 'partyid');
    }

}
