<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RapportQuotidien
 * 
 * @property int $id
 * @property int $personnel_id
 * @property int $mission_id
 * @property string $name
 * @property string $description
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Mission $mission
 * @property Personnel $personnel
 *
 * @package App\Models
 */
class RapportQuotidien extends Model
{
	protected $table = 'rapport_quotidien';

	protected $casts = [
		'personnel_id' => 'int',
		'mission_id' => 'int'
	];

	protected $fillable = [
		'personnel_id',
		'mission_id',
		'name',
		'description'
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
