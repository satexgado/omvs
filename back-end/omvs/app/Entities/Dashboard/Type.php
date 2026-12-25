<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Type
 * 
 * @property int $id
 * @property string $name
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|Mission[] $missions
 *
 * @package App\Models
 */
class Type extends Model
{
	protected $table = 'type';

	protected $fillable = [
		'name'
	];

	public function missions()
	{
		return $this->hasMany(Mission::class);
	}
}
