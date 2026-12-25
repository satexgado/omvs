<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Budget
 * 
 * @property int $id
 * @property int $imputation_id
 * @property int $mission_id
 * 
 * @property Imputation $imputation
 * @property Mission $mission
 *
 * @package App\Models
 */
class Budget extends Model
{
	protected $table = 'budget';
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
		return $this->belongsTo(Imputation::class);
	}

	public function mission()
	{
		return $this->belongsTo(Mission::class);
	}
}
