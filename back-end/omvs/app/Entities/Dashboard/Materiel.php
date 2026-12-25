<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Materiel
 * 
 * @property int $id
 * @property int $designation_id
 * @property int $quantite
 * @property int $mission_id
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property \App\Models\Designation $designation
 * @property \App\Models\Mission $mission
 *
 * @package App\Models
 */
class Materiel extends Eloquent
{
	protected $table = 'materiel';

	protected $casts = [
		'designation_id' => 'int',
		'quantite' => 'int',
		'mission_id' => 'int'
	];

	protected $fillable = [
		'designation_id',
		'quantite',
		'mission_id'
	];

	public function designation()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Designation::class);
	}

	public function mission()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Mission::class);
	}
}
