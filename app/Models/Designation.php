<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Designation
 * 
 * @property int $id
 * @property string $name
 * @property int $quantite
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * 
 * @property Collection|Materiel[] $materiels
 *
 * @package App\Models
 */
class Designation extends Model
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
		return $this->hasMany(Materiel::class);
	}
}
