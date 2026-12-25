<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Personnel
 * 
 * @property int $id
 * @property string $nom
 * @property string $prenom
 * @property string $sexe
 * @property string $adresse
 * @property string $situation_matrimoniale
 * @property int $departement_id
 * @property int $poste_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Departement $departement
 * @property Poste $poste
 * @property Collection|Equipe[] $equipes
 * @property Collection|Evaluation[] $evaluations
 * @property Collection|Mission[] $missions
 * @property Collection|RapportFinal[] $rapport_finals
 * @property Collection|RapportQuotidien[] $rapport_quotidiens
 *
 * @package App\Models
 */
class Personnel extends Model
{
	protected $table = 'personnel';

	protected $casts = [
		'departement_id' => 'int',
		'poste_id' => 'int'
	];

	protected $fillable = [
		'nom',
		'prenom',
		'sexe',
		'adresse',
		'situation_matrimoniale',
		'departement_id',
		'poste_id'
	];

	public function departement()
	{
		return $this->belongsTo(Departement::class);
	}

	public function poste()
	{
		return $this->belongsTo(Poste::class);
	}

	public function equipes()
	{
		return $this->hasMany(Equipe::class);
	}

	public function evaluations()
	{
		return $this->hasMany(Evaluation::class);
	}

	public function missions()
	{
		return $this->hasMany(Mission::class);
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
