<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Poste
 * 
 * @property int $id
 * @property string $name
 * 
 * @property Collection|Personnel[] $personnels
 *
 * @package App\Models
 */
class Poste extends Model
{
	protected $table = 'poste';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function personnels()
	{
		return $this->hasMany(Personnel::class);
	}
}
