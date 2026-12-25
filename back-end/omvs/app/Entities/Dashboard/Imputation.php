<?php

/**
 * Created by Reliese Model.
 * Date: Sat, 18 Apr 2020 15:49:32 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Imputation
 * 
 * @property int $id
 * @property string $name
 * 
 * @property \Illuminate\Database\Eloquent\Collection $budgets
 *
 * @package App\Models
 */
class Imputation extends Eloquent
{
	protected $table = 'imputation';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];

	public function budgets()
	{
		return $this->hasMany(\App\Entities\Dashboard\Budget::class);
	}
}
