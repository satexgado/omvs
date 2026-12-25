<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Etat
 * 
 * @property int $id
 * @property string $name
 * @property string $table
 * 
 * @property Collection|Mission[] $missions
 * @property Collection|Objection[] $objections
 *
 * @package App\Models
 */
class Etat extends Model
{
	protected $table = 'etat';
	public $timestamps = false;

	protected $fillable = [
		'name',
		'table'
	];

	public function missions()
	{
		return $this->hasMany(Mission::class, 'niveau_id');
	}

	public function objections()
	{
		return $this->hasMany(Objection::class);
	}
}
