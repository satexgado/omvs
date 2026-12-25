<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Organisation
 * 
 * @property int $id
 * @property string $name
 * @property string $tel
 * @property string $email
 * @property int $ville_id
 * 
 * @property \App\Models\Ville $ville
 * @property \Illuminate\Database\Eloquent\Collection $missions
 *
 * @package App\Models
 */
class Organisation extends Eloquent
{
	protected $table = 'organisation';
	public $timestamps = false;

	protected $casts = [
		'ville_id' => 'int'
	];

	protected $fillable = [
		'name',
		'tel',
		'email',
		'ville_id'
	];

	public function ville()
	{
		return $this->belongsTo(\App\Entities\Dashboard\Ville::class);
	}

	public function missions()
	{
		return $this->hasMany(\App\Entities\Dashboard\Mission::class);
	}
}
