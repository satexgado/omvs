<?php

/**
 * Created by Reliese Model.
 */

namespace App\Entities\Dashboard;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PasswordReset
 * 
 * @property string $email
 * @property string $token
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property int $id
 *
 * @package App\Models
 */
class PasswordReset extends Model
{
	protected $table = 'password_resets';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int'
	];

	protected $hidden = [
		'token'
	];

	protected $fillable = [
		'email',
		'token',
		'id'
	];
}
