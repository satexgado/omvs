<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Optimus\Bruno\EloquentBuilderTrait;
use App\Optimus\Bruno\LaravelController;
use App\Entities\Dashboard\Departement;

class DepartementController extends LaravelController
{
    use EloquentBuilderTrait;

    public function getAll(Request $request)
    {
        // Parse the resource options given by GET parameters
        $resourceOptions = $this->parseResourceOptions();

        $query = Departement::query();
        $this->applyResourceOptions($query, $resourceOptions);

      
        $items = $query->get();
        // Parse the data using Optimus\Architect
        $parsedData = $this->parseData($items, $resourceOptions, 'data');
        
        // Create JSON response of parsed data
        return $this->response($parsedData);
    }

}
