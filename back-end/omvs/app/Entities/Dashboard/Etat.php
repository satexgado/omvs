<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Etat
 * 
 * @property int $id
 * @property string $name
 * @property string $table
 * 
 * @property \Illuminate\Database\Eloquent\Collection $missions
 * @property \Illuminate\Database\Eloquent\Collection $objections
 *
 * @package App\Models
 */
class Etat extends Eloquent
{
	protected $table = 'etat';
	public $timestamps = false;

	protected $fillable = [
		'name',
		'table'
	];

	public function missions()
	{
		return $this->hasMany(\App\Entities\Dashboard\Mission::class, 'niveau_id');
	}

	public function objections()
	{
		return $this->hasMany(\App\Entities\Dashboard\Objection::class);
	}
}
