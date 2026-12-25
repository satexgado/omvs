<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Pay
 * 
 * @property int $id
 * @property string $name
 * 
 * @property Collection|Ville[] $villes
 *
 * @package App\Models
 */
class Pay extends Model
{
	protected $table = 'pays';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function villes()
	{
		return $this->hasMany(Ville::class, 'pays_id');
	}
}
