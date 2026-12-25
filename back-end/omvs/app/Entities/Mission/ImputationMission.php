<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class ImputationMission extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'imputation_mission';
    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = [];

    public function imputation()
    {
        return $this->belongsTo('App\Entities\Mission\Imputation');
    }

}
