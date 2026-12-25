<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RapportFinal
 * 
 * @property int $id
 * @property int $personnel_id
 * @property int $mission_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Mission $mission
 * @property Personnel $personnel
 *
 * @package App\Models
 */
class RapportFinal extends Model
{
	protected $table = 'rapport_final';

	protected $casts = [
		'personnel_id' => 'int',
		'mission_id' => 'int'
	];

	protected $fillable = [
		'personnel_id',
		'mission_id'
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
