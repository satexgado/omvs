<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class Itineraire extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'itineraire';
    public $timestamps = false;

    /**
     * @var array
     */
    protected $fillable = ['localite_id', 'mission_id', 'objectif'];

    public function localite()
    {
        return $this->belongsTo('App\Entities\Localisation\Ville');
    }

    public function mission()
    {
        return $this->belongsTo('App\Entities\Mission\Mission');
    }
}
