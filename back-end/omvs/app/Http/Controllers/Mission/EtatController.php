<?php

namespace App\Http\Controllers\Mission;

use App\Repositories\Mission\EtatRepository;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class EtatController extends Controller
{
    protected $repository;

    public function __construct(EtatRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->getData('name');
        return $this->repository->response($dtaa);
    }


     public function by_table($table)
    {
        $data = $this->repository->r_by_table($table);
        return $this->repository->response($data);
    }
}
