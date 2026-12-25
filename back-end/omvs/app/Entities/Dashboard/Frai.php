<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Frai
 * 
 * @property int $id
 * @property string $name
 * @property float $montant
 * @property int $mission_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property \App\Models\Mission $mission
 *
 * @package App\Models
 */
class Frai extends Eloquent
{
	protected $casts = [
		'montant' => 'float',
		'mission_id' => 'int'
	];

	protected $fillable = [
		'name',
		'montant',
		'mission_id'
	];

	public function mission()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Mission::class);
	}
}
