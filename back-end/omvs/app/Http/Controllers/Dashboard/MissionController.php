<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder as myBuilder;
use App\Optimus\Bruno\EloquentBuilderTrait;
use App\Optimus\Bruno\LaravelController;
use App\Entities\Dashboard\Mission;
use App\Entities\Dashboard\Ville;
use Illuminate\Support\Facades\DB;

class MissionController extends LaravelController
{
    use EloquentBuilderTrait;

    public function getTableau(Request $request)
    {
        // Parse the resource options given by GET parameters
        $resourceOptions = $this->parseResourceOptions();

        $query = Mission::query();
        $this->applyResourceOptions($query, $resourceOptions);
      
        if(isset($request->paginate)) {
            $items = $query->paginate($request->paginate);
            $parsedData = $items;

        } else {
            $items = $query->get();
            // Parse the data using Optimus\Architect
            $parsedData = $this->parseData($items, $resourceOptions, 'data');
        }
        
        // Create JSON response of parsed data
        return $this->response($parsedData);
    }

    public function getAll(Request $request)
    {
        $parsedData = array();
        foreach ($request->all() as $param) {
            // Parse the resource options given by GET parameters
            $resourceOptions = $this->parseArrayOptions($param['query']);

            $query = Mission::query();
            $this->applyResourceOptions($query, $resourceOptions);

            $items = $query->get();
            array_push($parsedData , 
                array("libelle" => $param['libelle'], "couleur" => $param['couleur'], "type" => $param['type'], "data" => $items)
            );
        }
        // return response()
        // ->json($parsedData);
        // Create JSON response of parsed data
        return $this->response($parsedData);
    }

    public function filterSearchString(myBuilder $query, $method, $clauseOperator, $value, $in)
    {
        $query->where('mission.name', 'like', "%" .$value . "%");
    }
    
    public function filterPaysId(myBuilder $query, $method, $clauseOperator, $value, $in)
    {
        if($value) {
            $query->whereHas('ville.pay', function ($query) use ($value) {
                $query->where('pays.id', $value);
            });
        }
    }

    public function filterImputationId(myBuilder $query, $method, $clauseOperator, $value, $in)
    {
        if($value) {
            $query->whereHas('budgets', function ($query) use ($value) {
                $query->where('imputation_mission.imputation_id', $value);
            });
        }
    }

    public function filterOrPaysId(myBuilder $query, $method, $clauseOperator, $value, $in)
    {
        if($value) {
            $query->orWhereHas('ville.pay', function ($query) use ($value) {
                $query->where('pays.id', $value);
            });
        }
    }

    public function filterMembreEquipeId(myBuilder $query, $method, $clauseOperator, $value, $in)
    {
        if($value) {
            $query->orWhereHas('equipes', function ($query) use ($value) {
                $query->where('equipe.personnel_id', $value);
            });
        }
    }

    public function sortGrpAnneeNbmission(myBuilder $query,  $value) {
        if ($value) {
            $query->selectRaw('year(start) libelle, count(*) data')
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
            }
    }

    public function sortGrpAnneeNote(myBuilder $query,  $value) {
        if ($value) {
            $query->join('evaluation', 'evaluation.mission_id', '=', 'mission.id')
            ->join('note', 'note.id', '=', 'evaluation.note')
            ->selectRaw('year(start) libelle, AVG(note.note) data')
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpAnneeBudget(myBuilder $query,  $value) {
        if ($value) {
            $query->join('frais', 'frais.mission_id', '=', 'mission.id')
            ->selectRaw('year(start) libelle, sum(frais.montant) data')
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
            }
    }

    public function sortGrpMoisNbmission(myBuilder $query,  $value) {
        if ($value) {
            $query->selectRaw("CONCAT(month(start),'/',year(start)) libelle, count(*) data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpMoisBudget(myBuilder $query,  $value) {
        if ($value) {
            $query->join('frais', 'frais.mission_id', '=', 'mission.id')
            ->selectRaw("CONCAT(month(start),'/',year(start)) libelle, sum(frais.montant) data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
            }
    }

    public function sortGrpMoisNote(myBuilder $query,  $value) {
        if ($value) {
            $query->join('evaluation', 'evaluation.mission_id', '=', 'mission.id')
            ->join('note', 'note.id', '=', 'evaluation.note')
            ->selectRaw("CONCAT(month(start),'/',year(start)) libelle, AVG(note.note) data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpDepartementNbmission(myBuilder $query,  $value) {
        if ($value) {
            $query->join('departement', 'departement.id', '=', 'mission.departement_id')
            ->selectRaw("departement.name libelle, count(*) data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpDepartementPourcentageMission(myBuilder $query,  $value) {
        if ($value) {
            $query->join('departement', 'departement.id', '=', 'mission.departement_id')
            ->selectRaw("departement.name libelle,  (count(*)  / (select count(*) from mission))*100 as data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpDepartementBudget(myBuilder $query,  $value) {
        if ($value) {
            $query->join('frais', 'frais.mission_id', '=', 'mission.id')
            ->join('departement', 'departement.id', '=', 'mission.departement_id')
            ->selectRaw('departement.name libelle, sum(frais.montant) data')
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
            }
    }

    public function sortGrpDepartementNote(myBuilder $query,  $value) {
        if ($value) {
            $query->join('evaluation', 'evaluation.mission_id', '=', 'mission.id')
            ->join('departement', 'departement.id', '=', 'mission.departement_id')
            ->join('note', 'note.id', '=', 'evaluation.note')
            ->selectRaw("departement.name libelle, AVG(note.note) data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpLocaliteNbmission(myBuilder $query,  $value) {
        if ($value) {
            $query->join('ville', 'ville.id', '=', 'mission.localite_id')
            ->selectRaw("ville.name libelle, count(*) data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpLocaliteBudget(myBuilder $query,  $value) {
        if ($value) {
            $query->join('frais', 'frais.mission_id', '=', 'mission.id')
            ->join('ville', 'ville.id', '=', 'mission.localite_id')
            ->selectRaw('ville.name libelle, sum(frais.montant) data')
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
            }
    }

    public function sortGrpLocalitePourcentageMission(myBuilder $query,  $value) {
        if ($value) {
            $query->join('ville', 'ville.id', '=', 'mission.departement_id')
            ->selectRaw("ville.name libelle,  count(*) *100 / (select count(*) from mission) as data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpLocaliteNote(myBuilder $query,  $value) {
        if ($value) {
            $query->join('evaluation', 'evaluation.mission_id', '=', 'mission.id')
            ->join('ville', 'ville.id', '=', 'mission.localite_id')
            ->join('note', 'note.id', '=', 'evaluation.note')
            ->selectRaw("ville.name libelle, AVG(note.note) data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpPaysNbmission(myBuilder $query,  $value) {
        if ($value) {
            $query->join('ville', 'ville.id', '=', 'mission.localite_id')
            ->join('pays', 'pays.id', '=', 'ville.pays_id')
            ->selectRaw("pays.name libelle, count(*) data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpPaysBudget(myBuilder $query,  $value) {
        if ($value) {
            $query->join('frais', 'frais.mission_id', '=', 'mission.id')
            ->join('ville', 'ville.id', '=', 'mission.localite_id')
            ->join('pays', 'pays.id', '=', 'ville.pays_id')
            ->selectRaw('pays.name libelle, sum(frais.montant) data')
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
            }
    }

    public function sortGrpPaysPourcentageMission(myBuilder $query,  $value) {
        if ($value) {
            $query->join('ville', 'ville.id', '=', 'mission.localite_id')
            ->join('pays', 'pays.id', '=', 'ville.pays_id')
            ->selectRaw("pays.name libelle, ( count(*)  / (select count(*) from mission)) * 100 as data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

    public function sortGrpPaysNote(myBuilder $query,  $value) {
        if ($value) {
            $query->join('evaluation', 'evaluation.mission_id', '=', 'mission.id')
            ->join('ville', 'ville.id', '=', 'mission.localite_id')
            ->join('pays', 'pays.id', '=', 'ville.pays_id')
            ->join('note', 'note.id', '=', 'evaluation.note')
            ->selectRaw("pays.name libelle, AVG(note.note) data")
                ->groupBy('libelle')
                ->orderBy('libelle', 'asc');
        }
    }

}
