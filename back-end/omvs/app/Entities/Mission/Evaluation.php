<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'evaluation';
    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['evaluation_objectif', 'note', 'impact', 'orientation', 'mission_id', 'personnel_id'];

    public function mission()
    {
        return $this->belongsTo('App\Entities\Mission\Mission');
    }

    public function note()
    {
        return $this->belongsTo('App\Entities\Mission\Note', 'note');
    }

}
