<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class Frais extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'frais';
    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['name', 'montant', 'mission_id'];

    public function mission()
    {
        return $this->belongsTo('App\Entities\Mission\Mission');
    }

}
