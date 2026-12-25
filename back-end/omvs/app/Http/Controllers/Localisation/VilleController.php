<?php

namespace App\Http\Controllers\Localisation;

use App\Http\Requests\Localisation\VilleRequest;
use App\Repositories\Localisation\VilleRepository;

use App\Http\Controllers\Controller;

class VilleController extends Controller
{
    protected $repository;
    protected $nbrPerPage = 14;

    public function __construct(VilleRepository $repository)
    {
        $this->repository = $repository;
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = $this->repository->r_index();
        return $this->repository->response($data);
    }

    public function get_all()
    {
        $data = $this->repository->getData('name');
        return $this->repository->response($data);
    }

    public function get_by_pays($pays_id)
    {
        $data = $this->repository->r_get_by_pays($pays_id);
        return $this->repository->response($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(VilleRequest $request)
    {   
        $data = $this->repository->store($request->all());
        return $this->show($data->id);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data = $this->repository->r_find($id);

        return $this->repository->response($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(VilleRequest $request, $id)
    {   
        $data = $this->repository->update($id, $request->all());
        if($data)
        {
            return $this->show($id);
        }
        else
        {
             return $this->repository->response(false);
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        return $this->repository->response($this->repository->destroy($id));
        
    }
}
