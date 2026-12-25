<?php

namespace App\Repositories\RH;

use Illuminate\Support\Facades\DB;
use App\Repositories\ResourceRepository;
use App\Entities\RH\Personnel;

class PersonnelRepository extends ResourceRepository
{
   public function __construct(Personnel $model)
   {
      $this->model = $model;
   }

   public function r_index()
   {
      return $this->model
         ->with('poste', 'departement')
         ->latest()
         ->paginate($this->nbPerPage);
   }

   public function r_show($id)
   {
      return $this->model
         ->with('poste', 'departement', 'image')
         ->find($id);
   }

   public function r_mission_by_user($id)
   {
      return $this->model
         ->with('poste', 'departement', 'image', 'missions.etat', 'missions.localite', 'missions.depart', 'missions.type')
         ->find($id);
   } 


   public function r_search($keyword)
   {
      return $this->model
         ->where(function ($query) use ($keyword) {
            $query->where(DB::raw('upper(nom)'), 'like', "%$keyword%")
               ->orWhere(DB::raw('upper(prenom)'), 'like', "%$keyword%")
               ->orWhere(DB::raw('upper(concat(prenom, " ", nom))'), 'like', "%$keyword%")
               ->orWhere(DB::raw('upper(concat(nom, " ", prenom))'), 'like', "%$keyword%");
         })
         ->with('poste', 'departement', 'image')
         ->get();
   }


   public function r_search_for_equipe($keyword, $mission_id)
   {
      return $this->model
         ->whereDoesntHave('equipe', function($query) use ($mission_id) {
            $query->where('mission_id', $mission_id);
          })
         ->where(function ($query) use ($keyword) {
            $query->where(DB::raw('upper(nom)'), 'like', "%$keyword%")
               ->orWhere(DB::raw('upper(prenom)'), 'like', "%$keyword%")
               ->orWhere(DB::raw('upper(concat(prenom, " ", nom))'), 'like', "%$keyword%")
               ->orWhere(DB::raw('upper(concat(nom, " ", prenom))'), 'like', "%$keyword%");
         })
         ->with('poste', 'departement', 'image')
         ->get();
   }
}
