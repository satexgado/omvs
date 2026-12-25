<?php

/**
 * Created by Reliese Model.
 * Date: Thu, 02 Apr 2020 12:39:02 +0000.
 */

namespace App\Entities\Dashboard;

use Illuminate\Database\Eloquent\Model as Eloquent;

/**
 * Class Note
 * 
 * @property int $id
 * @property string $name
 * @property int $note
 * 
 * @property \Illuminate\Database\Eloquent\Collection $evaluations
 *
 * @package App\Models
 */
class Note extends Eloquent
{
	protected $table = 'note';
	public $timestamps = false;

	protected $casts = [
		'note' => 'int'
	];

	protected $fillable = [
		'name',
		'note'
	];

	public function evaluations()
	{
		return $this->hasMany(\App\Entities\Dashboard\Evaluation::class, 'note');
	}
}
