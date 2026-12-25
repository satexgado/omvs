<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Ville
 * 
 * @property int $id
 * @property string $name
 * @property int $pays_id
 * 
 * @property Pay $pay
 * @property Collection|Itineraire[] $itineraires
 * @property Collection|Mission[] $missions
 * @property Collection|Organisation[] $organisations
 *
 * @package App\Models
 */
class Ville extends Model
{
	protected $table = 'ville';
	public $timestamps = false;

	protected $casts = [
		'pays_id' => 'int'
	];

	protected $fillable = [
		'name',
		'pays_id'
	];

	public function pay()
	{
		return $this->belongsTo(Pay::class, 'pays_id');
	}

	public function itineraires()
	{
		return $this->hasMany(Itineraire::class, 'localite_id');
	}

	public function missions()
	{
		return $this->hasMany(Mission::class, 'localite_id');
	}

	public function organisations()
	{
		return $this->hasMany(Organisation::class);
	}
}
