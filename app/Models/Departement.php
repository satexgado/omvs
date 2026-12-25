<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Departement
 * 
 * @property int $id
 * @property string $name
 * @property int $process
 * 
 * @property Collection|Mission[] $missions
 * @property Collection|Objection[] $objections
 * @property Collection|Personnel[] $personnels
 *
 * @package App\Models
 */
class Departement extends Model
{
	protected $table = 'departement';
	public $timestamps = false;

	protected $casts = [
		'process' => 'int'
	];

	protected $fillable = [
		'name',
		'process'
	];

	public function missions()
	{
		return $this->hasMany(Mission::class);
	}

	public function objections()
	{
		return $this->hasMany(Objection::class);
	}

	public function personnels()
	{
		return $this->hasMany(Personnel::class);
	}
}
