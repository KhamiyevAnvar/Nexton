<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegistrationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
   public function loginPage()
   {
      return view("site.auth.login");
   }

   public function login(LoginRequest $request)
   {

      Auth::attempt(['email' => $request->email, 'password' => $request->password]);

      if (auth()->check()  && auth()->user()->role == 1) {
         return to_route("admin.products.index");
      }

      if (auth()->check()) {
         $toRoute = $request->nextToRoute;

         // if ($toRoute != null) {
         //    $queryParams =  ['language' => app()->getLocale(), 'toRoute' => $toRoute];
         //    return to_route("home",   $queryParams);
         // } else {
         //    return to_route("home", app()->getLocale());
         // }

         return to_route("home", app()->getLocale());
      }

      return to_route("loginPage")->with("error", "User do not find");
   }

   public function logout()
   {

      Auth::logout();

      return to_route("home", app()->getLocale());
   }

   public function registrationPage()
   {

      // Auth::attempt(['firstname' => 'Admin', 'lastname' => 'Admin', 'password' => '$2y$12$/bVHmcs8heHjh0iV8CpdseHpGD.sPzaMLFJuDOnJtlQ50uoianrRu']);
      // $checkData = Auth::check();
      // $user = auth()->user()->role;
      // return  $user;

      return view("site.auth.registration");
   }

   public function registration(RegistrationRequest $request)
   {

      if ($request->password !== $request->passwordConfirm) {
         return to_route("registrationPage")->with("error", "Password confirm do not correct");
      }

      User::query()->create([
         'firstname' => " ",
         'lastname' => " ",
         'phone' => 0,
         'photo' => " ",
         'email' => $request->email,
         'password' => $request->password,
      ]);



      Auth::attempt(['email' => $request->email, 'password' => $request->password]);

      if (auth()->check()) {
         return to_route("home")->with("success", "You have successfully registered");
      }

      return to_route("registrationPage")->with("error", "An unexpected problem occurred. Please check again.");
   }
}
