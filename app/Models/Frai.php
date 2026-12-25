<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Frai
 * 
 * @property int $id
 * @property string $name
 * @property float $montant
 * @property int $mission_id
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Mission $mission
 *
 * @package App\Models
 */
class Frai extends Model
{
	protected $table = 'frais';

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
		return $this->belongsTo(Mission::class);
	}
}
