<?php

namespace App\Http\Controllers\Mission;

use App\Repositories\Mission\MissionRepository;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MissionController extends Controller
{
    protected $repository;
    protected $nbrPerPage = 16;

    public function __construct(MissionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        $data = $this->repository->r_index($this->nbrPerPage, $archive = 0);
        return $this->repository->response($data);
    }

    public function archive()
    {
        $data = $this->repository->r_index($this->nbrPerPage, $archive = 1);
        return $this->repository->response($data);
    }



    public function calendar(Request $request)
    {
        $data = $this->repository->r_calendar($request->anyDate);
        return $this->repository->response($data);
    }

    public function get_by_type($id)
    {
        $data = $this->repository->r_get_by_type($id, $this->nbrPerPage, $archive = 0);
        return $this->repository->response($data);
    }

    public function get_by_etat($id)
    {
        $data = $this->repository->r_get_by_etat($id, $this->nbrPerPage, $archive = 0);
        return $this->repository->response($data);
    }

    public function get_by_niveau($id)
    {
        $data = $this->repository->r_get_by_niveau($id, $this->nbrPerPage, $archive = 0);
        return $this->repository->response($data);
    }


    public function details($id)
    {
        $data = $this->repository->r_show($id);
        return $this->repository->response($data);
    }

    public function search($keyword)
    {
        $data = $this->repository->r_search($keyword, $this->nbrPerPage, $archive = 0);
        return $this->repository->response($data);
    }

    public function store(Request $request)
    {
        $data = $this->repository->store($request->all());
        return $this->basic_details($data->id);
    }

    public function show($id)
    {
        $data = $this->repository->r_show($id);
        return $this->repository->response($data);
    }


    private function basic_details($id)
    {
        $data = $this->repository->r_basic_details($id);
        return $this->repository->response($data);
    }

    public function update(Request $request, $id)
    {
        $data = $this->repository->update($id, $request->all());
        if ($data) {
            return $this->basic_details($id);
        } else {
            return $this->repository->response(false);
        }
    }

    public function affect_imputation(Request $request, $id)
    {
        $mission = $this->repository->getById($id);

        if ($mission->imputations()->sync($request->all())) {
            return $this->repository->response(true);
        } else {
            return $this->repository->response(false);
        }
    }

    public function imputations_by_mission($mission_id)
    {
        $data = $this->repository->r_imputations_by_mission($mission_id);
        return $this->repository->response($data);
    }

    public function destroy($id)
    {
        // destroy file if exist
        $found = $this->repository->r_show($id);
        if (isset($found->image)) {
            if ($this->repository->destroy($id)) {
                // destroy file too
                return redirect()->action('Media\MediaController@destroy', [$found->ordre->id]);
            } else {
                return $this->repository->response(false);
            }
        } else {
            return $this->repository->response($this->repository->destroy($id));
        }
    }
}
