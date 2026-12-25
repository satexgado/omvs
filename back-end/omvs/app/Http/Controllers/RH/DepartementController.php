<?php

namespace App\Http\Controllers\RH;

use App\Repositories\RH\DepartementRepository;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DepartementController extends Controller
{
    protected $repository;
    protected $nbrPerPage = 20;

    public function __construct(DepartementRepository $repository)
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

    public function process()
    {
        $data = $this->repository->r_process();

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
