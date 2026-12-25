<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'materiel';
    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['designation_id', 'quantite', 'mission_id'];

    public function mission()
    {
        return $this->belongsTo('App\Entities\Mission\Mission');
    }

    public function designation()
    {
        return $this->belongsTo('App\Entities\Materiel\Designation');
    }

}
