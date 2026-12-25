<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Equipe
 * 
 * @property int $id
 * @property int $personnel_id
 * @property int $mission_id
 * @property string $resultat
 * @property string $role
 * @property string $description
 * @property int $responsable
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int $role_id
 * 
 * @property Mission $mission
 * @property Personnel $personnel
 *
 * @package App\Models
 */
class Equipe extends Model
{
	protected $table = 'equipe';

	protected $casts = [
		'personnel_id' => 'int',
		'mission_id' => 'int',
		'responsable' => 'int',
		'role_id' => 'int'
	];

	protected $fillable = [
		'personnel_id',
		'mission_id',
		'resultat',
		'role',
		'description',
		'responsable',
		'role_id'
	];

	public function mission()
	{
		return $this->belongsTo(Mission::class);
	}

	public function personnel()
	{
		return $this->belongsTo(Personnel::class);
	}

	public function role()
	{
		return $this->belongsTo(Role::class);
	}
}
