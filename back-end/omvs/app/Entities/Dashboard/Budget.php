<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Budget
 * 
 * @property int $id
 * @property int $imputation_id
 * @property int $mission_id
 * 
 * @property \App\Models\Imputation $imputation
 * @property \App\Models\Mission $mission
 *
 * @package App\Models
 */
class Budget extends Eloquent
{
	protected $table = 'imputation_mission';
	public $timestamps = false;

	protected $casts = [
		'imputation_id' => 'int',
		'mission_id' => 'int'
	];

	protected $fillable = [
		'imputation_id',
		'mission_id'
	];

	public function imputation()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Imputation::class);
	}

	public function mission()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Mission::class);
	}
}
