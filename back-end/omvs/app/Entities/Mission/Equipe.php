<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class Equipe extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'equipe';
    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['mission_id', 'personnel_id', 'role_id', 'description', 'responsable'];

    public function mission()
    {
        return $this->belongsTo('App\Entities\Mission\Mission');
    }

    
    public function personnel()
    {
        return $this->belongsTo('App\Entities\RH\Personnel');
    }

    public function role()
    {
        return $this->belongsTo('App\Entities\RH\Role');
    }

    public function billet()
    {
        return $this->hasOne('App\Entities\Media\Media', 'parent_id')->where('table', 'equipe');
    }

}
