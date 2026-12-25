<?php

namespace App\Http\Controllers\Media;

use App\Http\Requests\Media\MediaRequest;
use App\Repositories\Media\MediaRepository;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    protected $repository;
    protected $imageRepository;

    public function __construct(MediaRepository $repository)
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
        return $this->repository->response(false);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MediaRequest $request)
    {
        $data = false; // initial data state. if all fall down, will return false

        if($request->has('files'))
        {
            // get forms inputs
            $formData = $request->all();

            $data = array(); // will contains all files we will store in database
            foreach ($request->file('files') as $file)
            {   
                // store and get new file path
                $formData['url'] =  $file->store('Media');
                // store file information in database
                $data[] =  $this->repository->store($formData);
            }

        }


        // return stored files
        return $this->repository->response($data);
    }

    public function show_media($type, $table, $parent_id)
    {
        $data = $this->repository->find_media($type, $table, $parent_id);
        return $this->repository->response($data);
    }


     public function show($id)
    {
        $data = $this->repository->getById($id);

        return $this->repository->response($data);
    }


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
        // find file path on database
        $media =  $this->repository->getById($id);
         // remove reference in database
        if ($this->repository->destroy($id))
        {
            // delete file on disk
            Storage::delete($media->url);
            return $this->repository->response(true);

        }
        else
        {
            return $this->repository->response(false);
        }
    }
}
