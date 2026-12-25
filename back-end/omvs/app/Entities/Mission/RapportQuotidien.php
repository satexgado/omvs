<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class RapportQuotidien extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'rapport_quotidien';
    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['name', 'description', 'mission_id', 'personnel_id'];

    public function mission()
    {
        return $this->belongsTo('App\Entities\Mission\Mission');
    }

}
