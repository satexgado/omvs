<?php

/**
 * Created by Reliese Model.
 * Date: Sat, 18 Apr 2020 15:50:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Mission
 * 
 * @property int $id
 * @property int $organisation_id
 * @property int $personnel_id
 * @property int $departement_id
 * @property int $type_id
 * @property int $depart
 * @property int $localite_id
 * @property int $niveau_id
 * @property string $name
 * @property \Carbon\Carbon $start
 * @property \Carbon\Carbon $end
 * @property int $etat_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property string $textColor
 * @property string $backgroundColor
 * @property string $borderColor
 * @property int $current_departement_traitement
 * @property int $moyen_transport
 * 
 * @property \App\Models\Ville $ville
 * @property \App\Models\Departement $departement
 * @property \App\Models\Etat $etat
 * @property \App\Models\Personnel $personnel
 * @property \App\Models\Transport $transport
 * @property \App\Models\Type $type
 * @property \App\Models\Organisation $organisation
 * @property \Illuminate\Database\Eloquent\Collection $budgets
 * @property \Illuminate\Database\Eloquent\Collection $equipes
 * @property \Illuminate\Database\Eloquent\Collection $evaluations
 * @property \Illuminate\Database\Eloquent\Collection $frais
 * @property \Illuminate\Database\Eloquent\Collection $itineraires
 * @property \Illuminate\Database\Eloquent\Collection $materiels
 * @property \Illuminate\Database\Eloquent\Collection $objections
 * @property \Illuminate\Database\Eloquent\Collection $rapport_finals
 * @property \Illuminate\Database\Eloquent\Collection $rapport_quotidiens
 *
 * @package App\Models
 */
class Mission extends Eloquent
{
	protected $table = 'mission';

	protected $appends = ['total_budget','avg_note'];

    public function getAvgNoteAttribute()
    {
		return $this->attributes['avg_note'] = $this->evaluations()->join('note', 'note.id', '=', 'evaluation.note')
		->selectRaw("AVG(note.note) note")->first()->note;
	}

	public function getTotalBudgetAttribute() {
        return $this->attributes['total_budget'] = $this->frais->sum('montant');
	}
	
	protected $casts = [
		'organisation_id' => 'int',
		'personnel_id' => 'int',
		'departement_id' => 'int',
		'type_id' => 'int',
		'depart' => 'int',
		'localite_id' => 'int',
		'niveau_id' => 'int',
		'etat_id' => 'int',
		'current_departement_traitement' => 'int',
		'moyen_transport' => 'int'
	];

	protected $dates = [
		'start',
		'end'
	];

	protected $fillable = [
		'organisation_id',
		'personnel_id',
		'departement_id',
		'type_id',
		'depart',
		'localite_id',
		'niveau_id',
		'name',
		'start',
		'end',
		'etat_id',
		'textColor',
		'backgroundColor',
		'borderColor',
		'current_departement_traitement',
		'moyen_transport'
	];

	public function ville()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Ville::class, 'localite_id');
	}

	public function departement()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Departement::class);
	}

	public function etat()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Etat::class, 'niveau_id');
	}

	public function personnel()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Personnel::class);
	}

	public function transport()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Transport::class, 'moyen_transport');
	}

	public function type()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Type::class);
	}

	public function organisation()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Organisation::class);
	}

	public function budgets()
	{
		return $this->hasMany(\App\Entities\Dashboard\Budget::class);
	}

	public function equipes()
	{
		return $this->hasMany(\App\Entities\Dashboard\Equipe::class);
	}

	public function evaluations()
	{
		return $this->hasMany(\App\Entities\Dashboard\Evaluation::class);
	}

	public function frais()
	{
		return $this->hasMany(\App\Entities\Dashboard\Frai::class);
	}

	public function itineraires()
	{
		return $this->hasMany(\App\Entities\Dashboard\Itineraire::class);
	}

	public function materiels()
	{
		return $this->hasMany(\App\Entities\Dashboard\Materiel::class);
	}

	public function objections()
	{
		return $this->hasMany(\App\Entities\Dashboard\Objection::class);
	}

	public function rapport_finals()
	{
		return $this->hasMany(\App\Entities\Dashboard\RapportFinal::class);
	}

	public function rapport_quotidiens()
	{
		return $this->hasMany(\App\Entities\Dashboard\RapportQuotidien::class);
	}
}
