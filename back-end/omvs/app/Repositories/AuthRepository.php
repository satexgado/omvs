<?php

namespace App\Repositories;

use App\Repositories\ResourceRepository;
use App\User;
use App\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetRequest;
use App\Mail\PasswordResetSuccess;



class AuthRepository extends ResourceRepository
{

     public function __construct(User $model, PasswordReset $passwordModel)
     {
          $this->model = $model;
          $this->passwordModel = $passwordModel;
     }

     public function r_register($inputs)
     {

          $validator = Validator::make($inputs, [
               'user_type' => 'numeric|required',
               'email' => 'string|email|max:255|unique:users',
               'password' => 'string|required|confirmed'
          ]);

          if ($validator->fails()) {
               $errors = array('success' => false, 'errors' => $validator->errors()->all());
               return $this->response($errors, true, 422);
          }

          $inputs['password'] = Hash::make($inputs['password']);
          $user = $this->store($inputs);

          $token = $user->createToken('grantUSer')->accessToken;
          $response = ['token' => $token, 'user' => $user];

          return $this->response($response);
     }

     public function r_login($request)
     {

          $user = $this->model->where('email', $request->email)->first();

          if ($user) {
               if (Hash::check($request->password, $user->password)) {
                    $token = $user->createToken('grantUSer')->accessToken;
                    $response = ['token' => $token];
                    return $this->response($response);
               } else {
                    $errors = ['success' => false, 'passwordIncorrect' => true];
                    return $this->response($errors, true, 422);
               }
          } else {
               $errors = ['success' => false, 'userNotFound' => false];
               return $this->response($errors, true, 422);
          }
     }

     public function r_logout($request)
     {
          $token = $request->user()->token();
          $token->revoke();
          return $this->response(true);
     }

     public function r_users()
     {
          return $this->response(['user' => Auth::user(), 'auth' => Auth::check()]);
     }

     /**
      * Create token
      * @return [string] token
      */
     private static function randomToken()
     {
          return sprintf(
               '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',

               // 32 bits for "time_low"
               mt_rand(0, 0xffff),
               mt_rand(0, 0xffff),

               // 16 bits for "time_mid"
               mt_rand(0, 0xffff),

               // 16 bits for "time_hi_and_version",
               // four most significant bits holds version number 4
               mt_rand(0, 0x0fff) | 0x4000,

               // 16 bits, 8 bits for "clk_seq_hi_res",
               // 8 bits for "clk_seq_low",
               // two most significant bits holds zero and one for variant DCE1.1
               mt_rand(0, 0x3fff) | 0x8000,

               // 48 bits for "node"
               mt_rand(0, 0xffff),
               mt_rand(0, 0xffff),
               mt_rand(0, 0xffff)
          );
     }


     /**
      * Create token password reset
      *
      * @param  [string] email
      * @return [string] message
      */
     public function r_create_token(Request $request)
     {
          $request->validate([
               'email' => 'required|string|email',
          ]);

          $user = $this->model->where('email', $request->email)->first();

          if (!$user) {
               $errors = ['success' => false, 'emailNotExist' => true];
               return $this->response($errors, true, 422);
          }

          $passwordReset = $this->passwordModel->updateOrCreate(
               ['email' => $user->email],
               [
                    'email' => $user->email,
                    'token' => self::randomToken()
               ]
          );

          if ($user && $passwordReset) {
               Mail::to($user->email)
                    ->send(new PasswordResetRequest($passwordReset->token, 'userName'));
               return $this->response('emailSent');
          }
     }
     /**
      * Find token password reset
      *
      * @param  [string] $token
      * @return [string] message
      * @return [json] passwordReset object
      */
     public function r_find_token($token)
     {
          $passwordReset = $this->passwordModel->where('token', $token)
               ->first();
          if (!$passwordReset) {
               $errors = ['success' => false, 'tokenInvalid' => true];
               return $this->response($errors, true, 422);
          }

          if (Carbon::parse($passwordReset->updated_at)->addMinutes(720)->isPast()) {
               $passwordReset->delete();
               $errors = ['success' => false, 'tokenInvalid' => true];
               return $this->response($errors, true, 422);
          }
          return $this->response('tokenIsValid');
     }
     /**
      * Reset password
      *
      * @param  [string] email
      * @param  [string] password
      * @param  [string] password_confirmation
      * @param  [string] token
      * @return [string] message
      * @return [json] user object
      */
     public function r_reset(Request $request)
     {
          $request->validate([
               'email' => 'required|string|email',
               'password' => 'required|string',
               'token' => 'required|string'
          ]);

          $passwordReset = $this->passwordModel->where([
               ['token', $request->token],
               ['email', $request->email]
          ])->first();

          if (!$passwordReset) {
               $errors = ['success' => false, 'tokenInvalid' => true];
               return $this->response($errors, true, 422);
          }

          $user = $this->model->where('email', $passwordReset->email)->first();


          if (!$user) {
               $errors = ['success' => false, 'emailNotExist' => true];
               return $this->response($errors, true, 422);
          }


          $user->password = Hash::make($request->password);
          $user->save();
          $passwordReset->delete();
          Mail::to($user->email)
          ->send(new PasswordResetSuccess('userName'));
          // $user->notify(new PasswordResetSuccess($passwordReset));

          return $this->response(true);
     }
}
