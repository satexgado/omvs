<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Itineraire
 * 
 * @property int $id
 * @property int $mission_id
 * @property int $localite_id
 * @property string $objectif
 * 
 * @property \App\Models\Mission $mission
 * @property \App\Models\Ville $ville
 *
 * @package App\Models
 */
class Itineraire extends Eloquent
{
	protected $table = 'itineraire';
	public $timestamps = false;

	protected $casts = [
		'mission_id' => 'int',
		'localite_id' => 'int'
	];

	protected $fillable = [
		'mission_id',
		'localite_id',
		'objectif'
	];

	public function mission()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Mission::class);
	}

	public function ville()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Ville::class, 'localite_id');
	}
}
