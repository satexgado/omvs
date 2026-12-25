<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Materiel
 * 
 * @property int $id
 * @property int $designation_id
 * @property int $quantite
 * @property int $mission_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Designation $designation
 * @property Mission $mission
 *
 * @package App\Models
 */
class Materiel extends Model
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
		return $this->belongsTo(Designation::class);
	}

	public function mission()
	{
		return $this->belongsTo(Mission::class);
	}
}
