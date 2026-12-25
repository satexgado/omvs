<?php

namespace App\Http\Controllers\Mission;

use App\Repositories\Mission\ImputationRepository;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ImputationController extends Controller
{
    protected $repository;
    protected $nbrPerPage = 20;

    public function __construct(ImputationRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->getPaginate($this->nbrPerPage, 'id');
        return $this->repository->response($data);
    }

    public function get_all()
    {
        $data = $this->repository->getData('name');
        return $this->repository->response($data);
    }

     public function store(Request $request)
    {
        $data = $this->repository->store($request->all());
        return $this->show($data->id);
    }


    public function show($id)
    {
        $data = $this->repository->getById($id);

        return $this->repository->response($data);
    }

    public function update(Request $request, $id)
    {
        $data = $this->repository->update($id, $request->all());
        if ($data) {
            return $this->show($id);
        } else {
            return $this->repository->response(false);
        }
    }


    public function destroy($id)
    {
        return $this->repository->response($this->repository->destroy($id));   
    }
}
