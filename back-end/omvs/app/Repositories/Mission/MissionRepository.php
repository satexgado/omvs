<?php

namespace App\Repositories\Mission;

use App\Repositories\ResourceRepository;
use App\Entities\Mission\Mission;
use App\Entities\Mission\ImputationMission;

class MissionRepository extends ResourceRepository
{
   public function __construct(Mission $model, ImputationMission $imputationMissionModel)
   {
      $this->model = $model;
      $this->imputationMissionModel = $imputationMissionModel;
   }

   public function r_index($nbrPerPage, $archive)
   {
      return $this->model
         ->where('archive', $archive)
         ->with('etat', 'localite', 'depart', 'type', 'departement', 'niveau')
         ->withCount('equipes')
         ->latest('id')
         ->paginate($nbrPerPage);
   }


   public function r_calendar($anyDate)
   {
      $month = date("m", strtotime($anyDate));

      return $this->model
         ->with('etat', 'localite', 'depart', 'type', 'departement', 'niveau')
         ->where('archive', 0)
         ->whereMonth('start', $month)
         ->get();
   }


   public function r_show($id)
   {
      return $this->model
         ->with('personnel.poste', 'etat', 'localite.pays', 'depart', 'type', 'departement', 'niveau', 'charges', 'documents', 'materiels.designation', 'itineraires.localite', 'imputations')
         ->find($id);
   }

   public function r_basic_details($id)
   {
      return $this->model
         ->with('etat', 'localite', 'depart', 'type', 'departement', 'niveau')
         ->find($id);
   }

   public function r_get_by_type($id, $nbrPerPage, $archive)
   {
      return $this->model
         ->where('type_id', $id)
         ->where('archive', $archive)
         ->with('etat', 'localite', 'depart', 'type', 'departement', 'niveau')
         ->paginate($nbrPerPage);
   }

   public function r_get_by_niveau($id, $nbrPerPage, $archive)
   {
      return $this->model
         ->where('niveau_id', $id)
         ->where('archive', $archive)
         ->with('etat', 'localite', 'depart', 'type', 'departement', 'niveau')
         ->paginate($nbrPerPage);
   }

   public function r_get_by_etat($id, $nbrPerPage, $archive)
   {
      return $this->model
         ->where('etat_id', $id)
         ->where('archive', $archive)
         ->with('etat', 'localite', 'depart', 'type', 'departement', 'niveau')
         ->paginate($nbrPerPage);
   }


   public function r_search($keyword, $nbrPerPage, $archive)
   {
      return $this->model
         ->with('etat', 'localite', 'depart', 'type', 'departement', 'niveau')
         ->where('archive', $archive)
         ->where(function ($query) use ($keyword) {
            $query->where('name', 'like', "%$keyword%")
               ->orWhere('description', 'like', "%$keyword%");
         })
         ->OrWhereHas('domaine', function ($query) use ($keyword) {
            $query->where('name', 'like', "%$keyword%");
         })
         ->OrWhereHas('certification', function ($query) use ($keyword) {
            $query->where('name', 'like', "%$keyword%");
         })
         ->paginate($nbrPerPage);
   }

   public function r_imputations_by_mission($mission_id)
   {
      return $this->imputationMissionModel
         ->with('imputation')
         ->where('mission_id', $mission_id)
         ->get();
   }
}
