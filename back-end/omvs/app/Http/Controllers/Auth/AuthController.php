<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Repositories\AuthRepository;
use Illuminate\Http\Request;

class AuthController extends Controller
{
	public function __construct(AuthRepository $repository)
	{
		$this->repository = $repository;
	}

	public function register(Request $request)
	{
		return $this->repository->r_register($request->all());
	}

	public function login(Request $request)
	{
		return $this->repository->r_login($request);
	}

	public function logout(Request $request)
	{
		return $this->repository->r_logout($request);
	}

	public function create_token(Request $request)
	{
		return $this->repository->r_create_token($request);
	}

	public function find_token($token)
	{
		return $this->repository->r_find_token($token);
	}

	public function reset(Request $request)
	{
		return $this->repository->r_reset($request);
	}


	public function users(Request $request)
	{
		return $this->repository->r_users($request);
	}
}
