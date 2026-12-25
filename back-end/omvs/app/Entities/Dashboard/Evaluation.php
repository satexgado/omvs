<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Evaluation
 * 
 * @property int $id
 * @property int $personnel_id
 * @property int $mission_id
 * @property string $evaluation_objectif
 * @property int $note
 * @property string $impact
 * @property string $orientation
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property \App\Models\Mission $mission
 * @property \App\Models\Personnel $personnel
 *
 * @package App\Models
 */
class Evaluation extends Eloquent
{
	protected $table = 'evaluation';

	protected $casts = [
		'personnel_id' => 'int',
		'mission_id' => 'int',
		'note' => 'int'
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
		return $this->belongsTo(\App\Entities\Dashboard\Mission::class);
	}

	public function note()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Note::class, 'note');
	}

	public function personnel()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Personnel::class);
	}
}
