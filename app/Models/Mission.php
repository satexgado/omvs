<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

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
 * @property Carbon $start
 * @property Carbon $end
 * @property int $etat_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string $textColor
 * @property string $backgroundColor
 * @property string $borderColor
 * @property int $current_departement_traitement
 * @property string $moyen_transport
 * 
 * @property Ville $ville
 * @property Departement $departement
 * @property Etat $etat
 * @property Personnel $personnel
 * @property Type $type
 * @property Organisation $organisation
 * @property Collection|Budget[] $budgets
 * @property Collection|Equipe[] $equipes
 * @property Collection|Evaluation[] $evaluations
 * @property Collection|Frai[] $frais
 * @property Collection|Itineraire[] $itineraires
 * @property Collection|Materiel[] $materiels
 * @property Collection|Objection[] $objections
 * @property Collection|RapportFinal[] $rapport_finals
 * @property Collection|RapportQuotidien[] $rapport_quotidiens
 *
 * @package App\Models
 */
class Mission extends Model
{
	protected $table = 'mission';

	protected $casts = [
		'organisation_id' => 'int',
		'personnel_id' => 'int',
		'departement_id' => 'int',
		'type_id' => 'int',
		'depart' => 'int',
		'localite_id' => 'int',
		'niveau_id' => 'int',
		'etat_id' => 'int',
		'current_departement_traitement' => 'int'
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
		return $this->belongsTo(Ville::class, 'localite_id');
	}

	public function departement()
	{
		return $this->belongsTo(Departement::class);
	}

	public function etat()
	{
		return $this->belongsTo(Etat::class, 'niveau_id');
	}

	public function personnel()
	{
		return $this->belongsTo(Personnel::class);
	}

	public function type()
	{
		return $this->belongsTo(Type::class);
	}

	public function organisation()
	{
		return $this->belongsTo(Organisation::class);
	}

	public function budgets()
	{
		return $this->hasMany(Budget::class);
	}

	public function equipes()
	{
		return $this->hasMany(Equipe::class);
	}

	public function evaluations()
	{
		return $this->hasMany(Evaluation::class);
	}

	public function frais()
	{
		return $this->hasMany(Frai::class);
	}

	public function itineraires()
	{
		return $this->hasMany(Itineraire::class);
	}

	public function materiels()
	{
		return $this->hasMany(Materiel::class);
	}

	public function objections()
	{
		return $this->hasMany(Objection::class);
	}

	public function rapport_finals()
	{
		return $this->hasMany(RapportFinal::class);
	}

	public function rapport_quotidiens()
	{
		return $this->hasMany(RapportQuotidien::class);
	}
}
