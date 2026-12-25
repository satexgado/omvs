<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class User
 * 
 * @property int $id
 * @property string $email
 * @property Carbon $email_verified_at
 * @property string $password
 * @property string $remember_token
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int $user_type_id
 * @property int $etat
 * 
 * @property UserType $user_type
 *
 * @package App\Models
 */
class User extends Model
{
	protected $table = 'users';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'user_type_id' => 'int',
		'etat' => 'int'
	];

	protected $dates = [
		'email_verified_at'
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'email',
		'email_verified_at',
		'password',
		'remember_token',
		'user_type_id',
		'etat'
	];

	public function user_type()
	{
		return $this->belongsTo(UserType::class);
	}
}
