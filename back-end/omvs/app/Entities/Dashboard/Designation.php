<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Designation
 * 
 * @property int $id
 * @property string $name
 * @property int $quantite
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * 
 * @property \Illuminate\Database\Eloquent\Collection $materiels
 *
 * @package App\Models
 */
class Designation extends Eloquent
{
	protected $table = 'designation';

	protected $casts = [
		'quantite' => 'int'
	];

	protected $fillable = [
		'name',
		'quantite'
	];

	public function materiels()
	{
		return $this->hasMany(\App\Entities\Dashboard\Materiel::class);
	}
}
