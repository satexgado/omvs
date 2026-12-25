<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:41:00 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Transport
 * 
 * @property int $id
 * @property string $name
 * 
 * @property \Illuminate\Database\Eloquent\Collection $missions
 *
 * @package App\Models
 */
class Transport extends Eloquent
{
	protected $table = 'transport';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function missions()
	{
		return $this->hasMany(\App\Entities\Dashboard\Mission::class, 'moyen_transport');
	}
}
