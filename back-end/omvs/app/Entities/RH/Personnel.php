<?php

namespace App\Entities\RH;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 */
class Personnel extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'personnel';

    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['nom', 'prenom', 'sexe', 'adresse', 'situation_matrimoniale', 'departement_id', 
    'poste_id'];



    public function poste()
    {
        return $this->belongsTo('App\Entities\RH\Poste');
    }

    public function departement()
    {
        return $this->belongsTo('App\Entities\RH\Departement');
    }

    public function image()
    {
        return $this->hasOne('App\Entities\Media\Media', 'parent_id')->where('table', 'personnel');
    }

    public function equipe()
    {
        return $this->hasMany('App\Entities\Mission\Equipe');
    }

    public function missions()
    {
        return $this->belongsToMany('App\Entities\Mission\Mission', 'equipe');
    }




}
