<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Objection
 * 
 * @property int $id
 * @property int $departement_id
 * @property int $mission_id
 * @property int $etat_id
 * @property string $name
 * @property string $description
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Departement $departement
 * @property Etat $etat
 * @property Mission $mission
 *
 * @package App\Models
 */
class Objection extends Model
{
	protected $table = 'objection';

	protected $casts = [
		'departement_id' => 'int',
		'mission_id' => 'int',
		'etat_id' => 'int'
	];

	protected $fillable = [
		'departement_id',
		'mission_id',
		'etat_id',
		'name',
		'description'
	];

	public function departement()
	{
		return $this->belongsTo(Departement::class);
	}

	public function etat()
	{
		return $this->belongsTo(Etat::class);
	}

	public function mission()
	{
		return $this->belongsTo(Mission::class);
	}
}
