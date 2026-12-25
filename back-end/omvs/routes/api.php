<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/



// public routes
Route::post('/login', 'Auth\AuthController@login')->name('login.api');
Route::post('/register', 'Auth\AuthController@register')->name('register.api');

Route::get('/password/find-token/{token}', 'Auth\AuthController@find_token');
Route::post('/password/create-token', 'Auth\AuthController@create_token');
Route::post('/password/reset', 'Auth\AuthController@reset');

// // private routes
// Route::middleware('auth:api')->group(function () {

//     Route::get('/logout', 'Auth\AuthController@logout')->name('logout');

//     Route::get('/users', 'Auth\AuthController@users');
// });


Route::get('etat/get-all/{table}', 'Mission\EtatController@by_table');

Route::get('pays/get-all', 'Localisation\PaysController@get_all');
Route::resource('pays', 'Localisation\PaysController');

Route::get('ville/get-all', 'Localisation\VilleController@get_all');
Route::get('ville/by-pays/{pays_id}', 'Localisation\VilleController@get_by_pays');
Route::resource('ville', 'Localisation\VilleController');

Route::get('materiel/designation/get-all', 'Materiel\DesignationController@get_all');
Route::get('materiel/search/{keyword}', 'Materiel\DesignationController@search');
Route::resource('materiel/designation', 'Materiel\DesignationController');

Route::get('rh/poste/get-all', 'RH\PosteController@get_all');
Route::resource('rh/poste', 'RH\PosteController');

Route::get('rh/role/get-all', 'RH\RoleController@get_all');
Route::resource('rh/role', 'RH\RoleController');

Route::get('rh/departement/get-all', 'RH\DepartementController@get_all');
Route::get('rh/departement/process', 'RH\DepartementController@process');
Route::resource('rh/departement', 'RH\DepartementController');

Route::get('rh/personnel/search/{keyword}', 'RH\PersonnelController@search');
Route::get('mission-by-user/{id}', 'RH\PersonnelController@mission_by_user');
Route::get('rh/personnel/search-for-equipe/{keyword}/{mission_id}', 'RH\PersonnelController@search_for_equipe');
Route::resource('rh/personnel', 'RH\PersonnelController');


Route::get('mission/type/get-all', 'Mission\TypeController@get_all');
Route::resource('mission/type', 'Mission\TypeController');

Route::get('mission/imputation/get-all', 'Mission\ImputationController@get_all');
Route::resource('mission/imputation', 'Mission\ImputationController');

Route::post('imputation/{id}', 'Mission\MissionController@affect_imputation');
Route::get('imputation/par-mission/{mission_id}', 'Mission\MissionController@imputations_by_mission');

Route::get('mission/note/get-all', 'Mission\NoteController@get_all');
Route::resource('mission/note', 'Mission\NoteController');

Route::get('frais/par-mission/{id}', 'Mission\FraisController@get_by_mission');
Route::resource('frais', 'Mission\FraisController');

Route::get('materiel/par-mission/{id}', 'Mission\MaterielController@get_by_mission');
Route::resource('materiel', 'Mission\MaterielController');

Route::get('equipe/par-mission/{id}', 'Mission\EquipeController@get_by_mission');
Route::resource('equipe', 'Mission\EquipeController');

Route::get('itineraire/par-mission/{id}', 'Mission\ItineraireController@get_by_mission');
Route::resource('itineraire', 'Mission\ItineraireController');

Route::get('rapport-quotidien/par-mission/{id}', 'Mission\RapportQuotidienController@get_by_mission');
Route::get('rapport-quotidien/par-personnel/{mission_id}/{personnel_id}', 'Mission\RapportQuotidienController@get_by_personnel');
Route::resource('rapport-quotidien', 'Mission\RapportQuotidienController');

Route::get('rapport-final/par-mission/{id}', 'Mission\RapportFinalController@get_by_mission');
Route::resource('rapport-final', 'Mission\RapportFinalController');


Route::get('evaluation/par-mission/{id}', 'Mission\EvaluationController@get_by_mission');
Route::resource('evaluation', 'Mission\EvaluationController');

Route::put('mission/etat', 'Mission\MissionController@etat');
Route::post('mission/calendrier', 'Mission\MissionController@calendar');
Route::get('mission/par-type/{slug}', 'Mission\MissionController@get_by_type');
Route::get('mission/par-etat/{slug}', 'Mission\MissionController@get_by_etat');
Route::get('mission/par-niveau/{slug}', 'Mission\MissionController@get_by_niveau');
Route::get('mission/details/{id}', 'Mission\MissionController@details');
Route::get('mission/search/{keyword}', 'Mission\MissionController@search');
Route::resource('mission', 'Mission\MissionController');

Route::get('archive', 'Mission\MissionController@archive');
Route::resource('archive', 'Mission\MissionController')->except(['index']);


Route::get('objection/par-mission/{mission_id}/{departement_id}', 'Mission\ObjectionController@get_by_mission');
Route::resource('objection', 'Mission\ObjectionController');


Route::get('media/show-media/{type}/{table}/{parent_id}', 'Media\MediaController@show_media');
Route::resource('media', 'Media\MediaController');


//DASHBOARD
Route::post('missions/all', 'Dashboard\MissionController@getAll');
Route::post('imputations/all', 'Dashboard\ImputationController@getAll');
Route::post('missions', 'Dashboard\MissionController@getTableau');
Route::post('departements/all', 'Dashboard\DepartementController@getAll');
Route::post('personnels/all', 'Dashboard\PersonnelController@getAll');
Route::post('types/all', 'Dashboard\TypeController@getAll');
Route::post('localites/all', 'Dashboard\LocaliteController@getAll');
Route::post('pays/all', 'Dashboard\PaysController@getAll');
Route::post('transports/all', 'Dashboard\TransportController@getAll');
Route::post('niveau/mission', 'Dashboard\EtatController@getNiveauMission');