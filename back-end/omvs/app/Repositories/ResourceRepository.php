<?php

namespace App\Repositories;

use App\Mutator;

abstract class ResourceRepository
{
	use Mutator;

	protected $model;
	protected $nbPerPage = 15;

    public function inscription()
    {
    	return 1;
    }

    private function isOk($element, $value='')
    {
    	if($element != $value)
    	{
    		return $element;
    	}

    	return;
    }

    public function getData($sort='', $column='')
	{	
		if($sort=='asc')
		{
			return $this->model->oldest($this->isOk($column))->get();
		}
		else if($sort=='desc')
		{
			return $this->model->latest($this->isOk($column))->get();
		}
		else
		{
			return $this->model->get();
		}
	}

    public function getPaginate($n, $column='')
	{
		if($column=='')
		{
			return $this->model->latest()->paginate($n);
		}
		else if(is_array($column))
		{
			return $this->model->where($column['champ'], $column['operator'], $column['application'])
			->latest()
			->paginate($n);
		}	
		else
		{
			return $this->model->latest($this->isOk($column))->paginate($n);
		}
	}

	public function store(Array $inputs)
	{
		return $this->model->create($inputs);
	}

	public function getById($id)
	{
		return $this->model->findOrFail($id);
	}

	public function update($id, Array $inputs)
	{
		return $this->getById($id)->update($inputs);
	}

	public function destroy($id)
	{
		return $this->getById($id)->delete();
	}


	public function createSlug($string) {

		$table = array(
				'Š'=>'S', 'š'=>'s', 'Đ'=>'Dj', 'đ'=>'dj', 'Ž'=>'Z', 'ž'=>'z', 'Č'=>'C', 'č'=>'c', 'Ć'=>'C', 'ć'=>'c',
				'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E',
				'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O',
				'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U', 'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss',
				'à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 'ç'=>'c', 'è'=>'e', 'é'=>'e',
				'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i', 'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o',
				'ô'=>'o', 'õ'=>'o', 'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ý'=>'y', 'ý'=>'y', 'þ'=>'b',
				'ÿ'=>'y', 'Ŕ'=>'R', 'ŕ'=>'r', '/' => '-', ' ' => '-'
		);
	
		// -- Remove duplicated spaces
		$stripped = preg_replace(array('/\s{2,}/', '/[\t\n]/'), ' ', $string);
	
		// -- Returns the slug
		return strtolower(strtr($string, $table));
	
	
	}



}