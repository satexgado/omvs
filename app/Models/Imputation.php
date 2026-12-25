<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Imputation
 * 
 * @property int $id
 * @property string $name
 * 
 * @property Collection|Budget[] $budgets
 *
 * @package App\Models
 */
class Imputation extends Model
{
	protected $table = 'imputation';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function budgets()
	{
		return $this->hasMany(Budget::class);
	}
}
