<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder as myBuilder;
use Optimus\Bruno\EloquentBuilderTrait;
use Optimus\Bruno\LaravelController;
use App\Models\Mission;
use Illuminate\Support\Facades\DB;
use Auth;

class MissionController extends LaravelController
{
    use EloquentBuilderTrait;

    public function getAll(Request $request)
    {
        
        // Parse the resource options given by GET parameters
        $resourceOptions = $this->parseResourceOptions();

        $query = Mission::query();
        $this->applyResourceOptions($query, $resourceOptions);

        $items = $query->selectRaw("CONCAT(month(start),'/',year(start)) libelle, count(*) data")
        ->groupBy('libelle')
        ->orderBy('libelle', 'desc')->get();
        $parsedData = $this->parseData($items, $resourceOptions, 'data');

        // Create JSON response of parsed data
        return $this->response($parsedData);
    }

    public function filterParentJournal(myBuilder $query, $method, $clauseOperator, $value, $in)
    {
        if ($value) {
            $query->whereHas('journals', function($query) use ($value){
                $query->where('id_masque_journal', $value );
             });
        }
    }

    public function filterGrpMonthYear(myBuilder $query, $method, $clauseOperator, $value, $in) {
        if ($value) {
            $query->selectRaw('year(created_at) year, monthname(created_at) month, count(*) data')
                ->groupBy('year', 'month')
                ->orderBy('year', 'desc');
            }
    }

    public function filterParentChaine(myBuilder $query, $method, $clauseOperator, $value, $in)
    {
        if ($value) {
            $query->whereHas('chaines', function($query) use ($value){
                $query->where('id_masque_chaine', $value );
             });
        }
    }

    public function filterSearchString(myBuilder $query, $method, $clauseOperator, $value)
    {
        if($value) {
            $query->orWhere('libelle_but', 'like', "%" .$value . "%");
        }
    }

}
