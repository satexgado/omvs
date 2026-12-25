<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Evaluation
 * 
 * @property int $id
 * @property int $personnel_id
 * @property int $mission_id
 * @property string $evaluation_objectif
 * @property string $note
 * @property string $impact
 * @property string $orientation
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Mission $mission
 * @property Personnel $personnel
 *
 * @package App\Models
 */
class Evaluation extends Model
{
	protected $table = 'evaluation';

	protected $casts = [
		'personnel_id' => 'int',
		'mission_id' => 'int'
	];

	protected $fillable = [
		'personnel_id',
		'mission_id',
		'evaluation_objectif',
		'note',
		'impact',
		'orientation'
	];

	public function mission()
	{
		return $this->belongsTo(Mission::class);
	}

	public function personnel()
	{
		return $this->belongsTo(Personnel::class);
	}
}
