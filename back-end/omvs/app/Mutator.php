<?php

namespace App;

Trait Mutator
{
	// check all query response and return false if their is an error
	public function response($response, $customFormat=false, $status=200)
	{
		if($response)
    {
      if ($customFormat)
      {
        return response()->json($response, $status);  
      }
      else
      {
        return response()->json([
            'success'=>true,
            'data'=> $response
        ], $status);
      }
    }
    else
    {
      return response()->json([
        'success'=>false
      ], 422);   
    }
	}
}