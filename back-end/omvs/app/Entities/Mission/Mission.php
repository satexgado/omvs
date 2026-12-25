<?php

namespace App\Entities\Mission;

use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    /**
     * The table associated with the model.
     * 
     * @var string
     */
    protected $table = 'mission';
    public $timestamps = true;

    /**
     * @var array
     */
    protected $fillable = ['name', 'type_id', 'depart', 'localite_id', 'urgent', 'start', 'end', 'etat_id', 'organisation_id', 'departement_id', 'personnel_id', 'niveau_id', 'budget', 'borderColor', 'textColor', 'backgroundColor', 'current_departement_traitement', 'moyen_transport', 'numero', 'imputation', 'archive'];

    public function etat()
    {
        return $this->belongsTo('App\Entities\Mission\Etat');
    }

    public function niveau()
    {
        return $this->belongsTo('App\Entities\Mission\Etat', 'niveau_id');
    }

    public function type()
    {
        return $this->belongsTo('App\Entities\Mission\Type');
    }

    public function charges()
    {
        return $this->hasMany('App\Entities\Mission\Frais');
    }

    public function equipes()
    {
        return $this->hasMany('App\Entities\Mission\Equipe');
    }

    public function materiels()
    {
        return $this->hasMany('App\Entities\Mission\Materiel');
    }

    public function itineraires()
    {
        return $this->hasMany('App\Entities\Mission\Itineraire');
    }

    public function localite()
    {
        return $this->belongsTo('App\Entities\Localisation\Ville');
    }

    public function depart()
    {
        return $this->belongsTo('App\Entities\Localisation\Ville', 'depart');
    }

    public function departement()
    {
        return $this->belongsTo('App\Entities\RH\Departement');
    }


    public function personnel()
    {
        return $this->belongsTo('App\Entities\RH\Personnel');
    }

    public function documents()
    {
        return $this->hasMany('App\Entities\Media\Media', 'parent_id')->where('table', 'mission');
    }

    public function imputations() 
    {
        return $this->belongsToMany('App\Entities\Mission\Imputation', "imputation_mission");
    }

}
