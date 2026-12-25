<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Role
 * 
 * @property int $id
 * @property string $name
 * 
 * @property Collection|Equipe[] $equipes
 *
 * @package App\Models
 */
class Role extends Model
{
	protected $table = 'role';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function equipes()
	{
		return $this->hasMany(Equipe::class);
	}
}
