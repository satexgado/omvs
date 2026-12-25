<?php

namespace App\Http\Controllers\RH;

use App\Repositories\RH\RoleRepository;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RoleController extends Controller
{
    protected $repository;
    protected $nbrPerPage = 20;

    public function __construct(RoleRepository $repository)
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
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
        $data = $this->repository->r_show($id);

        return $this->repository->response($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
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
