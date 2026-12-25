<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Itineraire
 * 
 * @property int $id
 * @property int $mission_id
 * @property int $localite_id
 * @property string $objectif
 * 
 * @property Mission $mission
 * @property Ville $ville
 *
 * @package App\Models
 */
class Itineraire extends Model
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
		return $this->belongsTo(Mission::class);
	}

	public function ville()
	{
		return $this->belongsTo(Ville::class, 'localite_id');
	}
}
