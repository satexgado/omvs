<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class Objection extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'objection';
    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['name',  'description', 'mission_id', 'etat_id', 'departement_id'];

    public function departement()
    {
        return $this->belongsTo('App\Entities\RH\Departement');
    }

    public function etat()
    {
        return $this->belongsTo('App\Entities\Mission\Etat');
    }
}
