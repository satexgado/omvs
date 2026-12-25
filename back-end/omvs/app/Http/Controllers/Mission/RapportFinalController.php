<?php

namespace App\Http\Controllers\Mission;

use App\Repositories\Mission\RapportFinalRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RapportFinalController extends Controller
{
    protected $repository;
    protected $nbrPerPage = 20;

    public function __construct(RapportFinalRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->getPaginate($this->nbrPerPage);
    }

    public function get_by_mission($id)
    {
        $data = $this->repository->r_by_mission($id);
        return $this->repository->response($data);
    }

    public function store(Request $request)
    {
        $data = $this->repository->store($request->all());
        return $this->show($data->id);
    }

    public function show($id)
    {
        $data = $this->repository->r_show($id);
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
        // destroy file if exist
        if ($this->repository->destroy($id)) {
            // destroy file too
            return redirect()->action('Media\MediaController@destroy', [$id]);
        } else {
            return $this->repository->response(false);
        }
    }
}
