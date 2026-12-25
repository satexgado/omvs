<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class RapportFinal extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'rapport_final';
    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['mission_id', 'personnel_id'];

    public function mission()
    {
        return $this->belongsTo('App\Entities\Mission\Mission');
    }

    public function document()
    {
        return $this->hasOne('App\Entities\Media\Media', 'parent_id')->where('table', 'rapport_final');
    }

}
