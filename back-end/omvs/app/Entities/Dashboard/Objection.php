<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Objection
 * 
 * @property int $id
 * @property int $departement_id
 * @property int $mission_id
 * @property int $etat_id
 * @property string $name
 * @property string $description
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property \App\Models\Departement $departement
 * @property \App\Models\Etat $etat
 * @property \App\Models\Mission $mission
 *
 * @package App\Models
 */
class Objection extends Eloquent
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
		return $this->belongsTo(\App\Entities\Dashboard\Departement::class);
	}

	public function etat()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Etat::class);
	}

	public function mission()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Mission::class);
	}
}
