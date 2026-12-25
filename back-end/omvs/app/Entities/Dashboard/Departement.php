<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Departement
 * 
 * @property int $id
 * @property string $name
 * @property int $process
 * 
 * @property \Illuminate\Database\Eloquent\Collection $missions
 * @property \Illuminate\Database\Eloquent\Collection $objections
 * @property \Illuminate\Database\Eloquent\Collection $personnels
 *
 * @package App\Models
 */
class Departement extends Eloquent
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
		return $this->hasMany(\App\Entities\Dashboard\Mission::class);
	}

	public function objections()
	{
		return $this->hasMany(\App\Entities\Dashboard\Objection::class);
	}

	public function personnels()
	{
		return $this->hasMany(\App\Entities\Dashboard\Personnel::class);
	}
}
